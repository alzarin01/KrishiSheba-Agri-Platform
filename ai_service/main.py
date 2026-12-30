"""Leaf disease diagnosis by our CNN.

ConvNeXt-Tiny, pre-trained on 400,000+ plant disease photos by Dong et al. (PDDD-PreTrain, Plant
Phenomics 2023, doi 10.34133/plantphenomics.0054, CC BY 4.0); its last stage and classifier were
trained by us on field photos of 13 crops, mostly from Bangladesh. See train/README.md.
Runs with ONNX Runtime, so the server needs neither TensorFlow nor PyTorch.
"""

import io
import json
import os
from contextlib import asynccontextmanager
from typing import Optional

import numpy as np
import onnxruntime as ort
from fastapi import FastAPI, File, Form, HTTPException, UploadFile
from PIL import Image, ImageOps, UnidentifiedImageError

from disease_catalog import CROPS, describe

MODELS = os.path.join(os.path.dirname(os.path.abspath(__file__)), "models")
MAX_FILE_BYTES = 10 * 1024 * 1024
MEAN = np.array([0.485, 0.456, 0.406], dtype=np.float32)
STD = np.array([0.229, 0.224, 0.225], dtype=np.float32)

# Below these scores the answer is reported as uncertain (chosen on photos kept out of training)
MIN_PROB = 0.40
MIN_PROB_KNOWN_CROP = 0.40

state = {"session": None, "classes": [], "load_error": None}


@asynccontextmanager
async def lifespan(app: FastAPI):
    try:
        with open(os.path.join(MODELS, "classes.json"), encoding="utf-8") as f:
            state["classes"] = json.load(f)
        options = ort.SessionOptions()
        if os.getenv("CNN_SMALL_SERVER"):  # a free host: one thread, and give memory back after each scan
            options.intra_op_num_threads = 1
            options.enable_cpu_mem_arena = False
        state["session"] = ort.InferenceSession(os.path.join(MODELS, "krishi_cnn.onnx"), options, providers=["CPUExecutionProvider"])
    except Exception as exc:
        state["load_error"] = str(exc)
    yield


app = FastAPI(title="KrishiSheba CNN leaf diagnosis", version="2.0.0", lifespan=lifespan)


@app.get("/health")
def health():
    loaded = state["session"] is not None
    return {
        "status": "ok" if loaded else "error",
        "model_loaded": loaded,
        "model_architecture": "ConvNeXt-Tiny (PDDD-PreTrain, fine-tuned on field photos)",
        "num_classes": len(state["classes"]),
        "crops": sorted(CROPS),
        "load_error": state["load_error"],
    }


def views(img: Image.Image) -> np.ndarray:
    """Several looks at the photo, averaged later. A long narrow photo (a rice leaf) is read piece by piece."""
    img = ImageOps.exif_transpose(img).convert("RGB")
    side, length = min(img.size), max(img.size)
    if length > 1.8 * side:
        steps = min(6, round(length / side))
        starts = [round(k * (length - side) / (steps - 1)) for k in range(steps)]
        boxes = [(a, 0, a + side, side) if img.width > img.height else (0, a, side, a + side) for a in starts]
        pictures = [img.crop(b) for b in boxes]
    else:
        square = ImageOps.fit(img, (side, side), Image.Resampling.BILINEAR)
        margin = side // 8
        centre = square.crop((margin, margin, side - margin, side - margin))
        pictures = [square, centre, ImageOps.mirror(centre)]
    batch = np.stack([np.asarray(p.resize((224, 224), Image.Resampling.BILINEAR), dtype=np.float32) / 255 for p in pictures])
    return ((batch - MEAN) / STD).transpose(0, 3, 1, 2)


@app.post("/predict")
async def predict(file: UploadFile = File(...), crop_hint: Optional[str] = Form(None)):
    if state["session"] is None:
        raise HTTPException(status_code=503, detail=f"CNN model is not loaded: {state['load_error'] or 'unavailable'}")

    contents = await file.read()
    if not contents or len(contents) > MAX_FILE_BYTES:
        raise HTTPException(status_code=400, detail="The file is empty or larger than 10 MB.")
    try:
        img = Image.open(io.BytesIO(contents))
        img.load()
    except (UnidentifiedImageError, OSError, ValueError):
        raise HTTPException(status_code=400, detail="Invalid or unsupported image file.")
    if min(img.size) < 50:
        raise HTTPException(status_code=422, detail="The image is too small (at least 50x50 pixels).")

    batch = views(img)
    if float(batch.std()) < 0.05:
        raise HTTPException(status_code=422, detail="The image is blank.")

    logits = state["session"].run(None, {"image": batch})[0].mean(axis=0)
    known_crop = crop_hint if crop_hint in CROPS else None
    if known_crop:
        # The crop is known, so only its own diseases compete.
        logits = np.array([v if c.startswith(known_crop + "__") else -np.inf for c, v in zip(state["classes"], logits)])
    probs = np.exp(logits - logits.max())
    probs /= probs.sum()

    top = [
        {**{k: d[k] for k in ("crop", "crop_bn", "name_en", "name_bn", "is_healthy")}, "class_key": key, "confidence": round(float(probs[i]) * 100, 2)}
        for i in probs.argsort()[-3:][::-1] if probs[i] > 0
        for key in [state["classes"][i]] for d in [describe(key)]
    ]
    best = describe(top[0]["class_key"])
    return {
        "is_uncertain": top[0]["confidence"] < 100 * (MIN_PROB_KNOWN_CROP if known_crop else MIN_PROB),
        "is_healthy": best["is_healthy"],
        "predicted_class": top[0]["class_key"],
        "detected_crop": best["crop"],
        "detected_crop_bn": best["crop_bn"],
        "crop_was_given": bool(known_crop),
        "disease_name_en": best["name_en"],
        "disease_name_bn": best["name_bn"],
        "cause": best["cause"],
        "confidence": round(top[0]["confidence"]),
        "symptoms": best["symptoms"], "symptoms_bn": best["symptoms_bn"],
        "treatment_organic": best["organic"], "treatment_organic_bn": best["organic_bn"],
        "treatment_chemical": best["chemical"], "treatment_chemical_bn": best["chemical_bn"],
        "top_predictions": top,
    }
