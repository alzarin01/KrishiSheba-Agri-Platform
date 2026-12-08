"""
Optional training / fine-tuning script for PlantVillage (or custom crop leaf datasets)
using TensorFlow/Keras MobileNetV2 / EfficientNetB0 transfer learning.

Expected directory layout:
  dataset/
    train/
      Potato___Early_blight/
      Potato___Late_blight/
      Potato___healthy/
      ...
    val/
      ...
"""

import argparse
import os
import tensorflow as tf
from tensorflow.keras import layers, models


def train(data_dir: str, output_model: str, classes_file: str, epochs: int = 8, batch_size: int = 32):
    train_dir = os.path.join(data_dir, "train")
    val_dir = os.path.join(data_dir, "val")

    img_size = (224, 224)

    train_ds = tf.keras.utils.image_dataset_from_directory(
        train_dir,
        image_size=img_size,
        batch_size=batch_size,
        label_mode="categorical",
    )
    val_ds = tf.keras.utils.image_dataset_from_directory(
        val_dir,
        image_size=img_size,
        batch_size=batch_size,
        label_mode="categorical",
    )

    class_names = train_ds.class_names
    num_classes = len(class_names)

    autotune = tf.data.AUTOTUNE
    train_ds = train_ds.prefetch(buffer_size=autotune)
    val_ds = val_ds.prefetch(buffer_size=autotune)

    base_model = tf.keras.applications.EfficientNetB0(
        include_top=False,
        weights="imagenet",
        input_shape=(224, 224, 3),
    )
    base_model.trainable = False

    inputs = tf.keras.Input(shape=(224, 224, 3))
    x = tf.keras.applications.efficientnet.preprocess_input(inputs)
    x = base_model(x, training=False)
    x = layers.GlobalAveragePooling2D()(x)
    x = layers.Dropout(0.3)(x)
    outputs = layers.Dense(num_classes, activation="softmax")(x)

    model = models.Model(inputs, outputs)
    model.compile(
        optimizer=tf.keras.optimizers.Adam(learning_rate=1e-3),
        loss="categorical_crossentropy",
        metrics=["accuracy"],
    )

    model.fit(train_ds, validation_data=val_ds, epochs=epochs)

    os.makedirs(os.path.dirname(output_model), exist_ok=True)
    model.save(output_model)
    with open(classes_file, "w", encoding="utf-8") as f:
        for idx, name in enumerate(class_names):
            f.write(f"{idx}: {name}\n")

    print(f"Saved trained CNN model to {output_model} ({num_classes} classes)")


if __name__ == "__main__":
    parser = argparse.ArgumentParser()
    parser.add_argument("--data_dir", required=True, help="Path containing train/ and val/ folders")
    parser.add_argument("--output_model", default="models/plant_disease_efficientnet.keras")
    parser.add_argument("--classes_file", default="models/class_names.txt")
    parser.add_argument("--epochs", type=int, default=8)
    args = parser.parse_args()
    train(args.data_dir, args.output_model, args.classes_file, epochs=args.epochs)
