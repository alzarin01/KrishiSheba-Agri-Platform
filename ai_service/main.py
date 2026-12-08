import io
import os
from contextlib import asynccontextmanager
from typing import Optional

import numpy as np
import tensorflow as tf
from fastapi import FastAPI, File, Form, HTTPException, UploadFile
from PIL import Image, UnidentifiedImageError
from tensorflow.keras.applications.efficientnet import preprocess_input

from disease_catalog import DISEASE_CATALOG

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "models", "plant_disease_efficientnet.keras")
CLASS_NAMES_PATH = os.path.join(BASE_DIR, "models", "class_names.txt")
IMAGE_SIZE = (224, 224)
MAX_FILE_BYTES = 10 * 1024 * 1024  # 10 MB

# Confidence thresholds to avoid hallucinating diagnoses on non-leaf/unclear images
MIN_CONFIDENCE_PROB = 0.55
MIN_CLEAR_PROB = 0.70
MIN_TOP2_MARGIN = 0.15

state = {
    "model": None,
    "class_names": {},
    "load_error": None,
}


def load_class_names(path: str) -> dict[int, str]:
    mapping: dict[int, str] = {}
    with open(path, "r", encoding="utf-8") as f:
        for line in f:
            line = line.strip()
            if ":" in line:
                idx_str, name = line.split(":", 1)
                mapping[int(idx_str.strip())] = name.strip()
    return mapping


@asynccontextmanager
async def lifespan(app: FastAPI):
    try:
        if not os.path.exists(MODEL_PATH):
            raise FileNotFoundError(f"Trained Keras model not found at {MODEL_PATH}")
        if not os.path.exists(CLASS_NAMES_PATH):
            raise FileNotFoundError(f"Class names file not found at {CLASS_NAMES_PATH}")

        state["class_names"] = load_class_names(CLASS_NAMES_PATH)
        state["model"] = tf.keras.models.load_model(MODEL_PATH)
        state["load_error"] = None
    except Exception as exc:
        state["model"] = None
        state["load_error"] = str(exc)
    yield


app = FastAPI(
    title="KrishiSheba CNN Plant Disease Diagnosis API",
    version="1.0.0",
    lifespan=lifespan,
)


@app.get("/health")
def health():
    loaded = state["model"] is not None
    return {
        "status": "ok" if loaded else "error",
        "model_loaded": loaded,
        "model_path": MODEL_PATH,
        "model_architecture": "EfficientNet CNN (TensorFlow/Keras, PlantVillage 38-class)",
        "num_classes": len(state["class_names"]),
        "load_error": state["load_error"],
    }


def format_fallback_metadata(class_key: str) -> dict:
    parts = class_key.split("___", 1)
    crop = parts[0].replace("_", " ").replace(",", "")
    cond = parts[1].replace("_", " ") if len(parts) > 1 else "Unknown"
    is_healthy = cond.lower() == "healthy"
    return {
        "crop": crop,
        "crop_bn": crop,
        "is_healthy": is_healthy,
        "name_en": f"{crop} - {cond}",
        "name_bn": f"{crop} - {cond}",
        "symptoms": "Visual leaf pattern matched PlantVillage class features.",
        "organic": "Consult a KrishiSheba agricultural expert for crop-specific organic guidance.",
        "chemical": "Consult a verified agronomist before applying chemical sprays.",
    }


@app.post("/predict")
async def predict(
    file: UploadFile = File(...),
    crop_hint: Optional[str] = Form(None),
):
    if state["model"] is None:
        raise HTTPException(
            status_code=503,
            detail=f"AI CNN model is not loaded: {state['load_error'] or 'unavailable'}",
        )

    contents = await file.read()
    if not contents:
        raise HTTPException(status_code=400, detail="Uploaded file is empty.")
    if len(contents) > MAX_FILE_BYTES:
        raise HTTPException(status_code=400, detail="Image exceeds maximum allowed size (10 MB).")

    try:
        with Image.open(io.BytesIO(contents)) as probe:
            probe.verify()
        with Image.open(io.BytesIO(contents)) as img:
            rgb_img = img.convert("RGB")
    except (UnidentifiedImageError, OSError, ValueError):
        raise HTTPException(status_code=400, detail="Invalid or unsupported image file.")

    width, height = rgb_img.size
    if width < 50 or height < 50:
        raise HTTPException(
            status_code=422,
            detail="Image resolution is too small (minimum 50x50 pixels required for CNN analysis).",
        )

    resized = rgb_img.resize(IMAGE_SIZE, Image.Resampling.BILINEAR)
    arr = np.asarray(resized, dtype=np.float32)

    if float(np.std(arr)) < 5.0:
        raise HTTPException(
            status_code=422,
            detail="Uploaded image appears blank or uniform without leaf details.",
        )

    batch = preprocess_input(np.expand_dims(arr, axis=0))
    probs = state["model"].predict(batch, verbose=0)[0]

    top_indices = probs.argsort()[-3:][::-1]
    top_idx = int(top_indices[0])
    second_idx = int(top_indices[1])

    top_prob = float(probs[top_idx])
    second_prob = float(probs[second_idx])
    margin = top_prob - second_prob

    top_predictions = []
    for idx in top_indices:
        key = state["class_names"].get(int(idx), f"Class_{idx}")
        meta = DISEASE_CATALOG.get(key) or format_fallback_metadata(key)
        top_predictions.append({
            "class_key": key,
            "crop": meta["crop"],
            "name_en": meta["name_en"],
            "name_bn": meta["name_bn"],
            "is_healthy": meta["is_healthy"],
            "confidence": round(float(probs[idx]) * 100, 2),
        })

    top_key = state["class_names"].get(top_idx, f"Class_{top_idx}")
    top_meta = DISEASE_CATALOG.get(top_key) or format_fallback_metadata(top_key)
    confidence_pct = int(round(top_prob * 100))

    # Detect uncertainty: low softmax score or close competing classes
    is_uncertain = (top_prob < MIN_CONFIDENCE_PROB) or (
        top_prob < MIN_CLEAR_PROB and margin < MIN_TOP2_MARGIN
    )

    if is_uncertain:
        candidates_str = ", ".join(
            f"{item['name_en']} ({item['confidence']}%)" for item in top_predictions
        )
        return {
            "status": "uncertain",
            "is_uncertain": True,
            "is_healthy": False,
            "predicted_class": top_key,
            "detected_crop": top_meta["crop"],
            "disease_name_en": "Uncertain Diagnosis — Unclear or Unsupported Leaf Image",
            "disease_name_bn": "অনিশ্চিত শনাক্তকরণ — ছবিটি স্পষ্ট নয় অথবা সমর্থিত ফসলের পাতা নয়",
            "confidence": confidence_pct,
            "raw_confidence": round(top_prob * 100, 2),
            "symptoms": (
                f"The CNN model could not reach a reliable diagnosis (top score: {round(top_prob * 100, 1)}%, "
                f"candidates: {candidates_str}). This happens if the photo is blurry, shows multiple crops/fruits together, "
                "contains heavy background clutter, or belongs to a crop outside the 38 PlantVillage classes "
                "(e.g., Rice or Brinjal)."
            ),
            "treatment_organic": (
                "Retake a clear, well-lit close-up photo of a single leaf against a plain background, or consult a verified KrishiSheba agricultural expert directly."
            ),
            "treatment_chemical": (
                "Do not apply chemical pesticides or fungicides based on an uncertain scan. Confirm the disease with an agricultural expert first."
            ),
            "crop_hint": crop_hint,
            "top_predictions": top_predictions,
        }

    crop_note = ""
    if crop_hint and crop_hint not in ("auto", "") and crop_hint.lower() not in top_key.lower():
        crop_note = (
            f" Note: You selected crop hint '{crop_hint}', while the CNN visually matched '{top_meta['crop']}'."
        )

    return {
        "status": "confident",
        "is_uncertain": False,
        "is_healthy": bool(top_meta["is_healthy"]),
        "predicted_class": top_key,
        "detected_crop": top_meta["crop"],
        "disease_name_en": top_meta["name_en"],
        "disease_name_bn": top_meta["name_bn"],
        "confidence": confidence_pct,
        "raw_confidence": round(top_prob * 100, 2),
        "symptoms": top_meta["symptoms"] + crop_note,
        "treatment_organic": top_meta["organic"],
        "treatment_chemical": top_meta["chemical"],
        "crop_hint": crop_hint,
        "top_predictions": top_predictions,
    }
