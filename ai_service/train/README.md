# How the CNN was made

**Base.** ConvNeXt-Tiny (`convnext_tiny-model-89.pth`) from PDDD-PreTrain: Dong X., Wang Q., Huang Q. et al.,
*PDDD-PreTrain: A Series of Commonly Used Pre-Trained Models Support Image-Based Plant Disease Diagnosis*,
Plant Phenomics, 2023, [doi:10.34133/plantphenomics.0054](https://doi.org/10.34133/plantphenomics.0054).
Weights: [Zenodo 7857578](https://zenodo.org/records/7857578), CC BY 4.0. The authors do not publish the names of
their 120 classes, so the last layer had to be replaced.

**Our part.** The first three stages stay as published. The last stage and a new classifier for 71 conditions of
13 crops were trained on about 14,000 photos, most of them taken in fields in Bangladesh. The datasets and their
licences are listed in `resources/data/ai-credits.json`.

**Order of the scripts.** `download_mendeley.py`, `download_plantvillage.py`, `unpack.py`, `unpack2.py` (photos),
`feat.py 2` and `head.py 3` (first training), `head2.py 1` (without a mixed folder that had been taken for potato
early blight), `more.py`, `feat2.py`, `head3.py` (more sources and healthy rice), `export.py` (ONNX, 34 MB).
They were run on a laptop CPU with torch 2.16, timm, scikit-learn, py7zr and onnxruntime; the paths inside are relative.

## Measured on photos not used for training

| Photos | Crop not given | Crop given |
|---|---|---|
| Held-out part of the training sources (1,800) | 89% | - |
| Held-out part of the sources added last: potato, rice, mango, tomato (474) | 87% | 91% |
| PlantDoc test split (128) | 79% | 84% |
| The earlier EfficientNet model on the same PlantDoc photos | 27% | 45% |

Limits: 13 of the 128 PlantDoc test photos also occur in the training photos, and PlantDoc may be part of the
authors' own pre-training data, so that row is optimistic. Photos from a source the model has never seen score
lower: before the last sources were added, those 474 photos scored 46%. Potato early and late blight, and maize
leaf blight and gray leaf spot, are still confused at times. The model knows leaves, not fruits.
