import torch,timm,pathlib,random,re
from PIL import Image,ImageOps
from torchvision import transforms as T
MEAN,STD=(0.485,0.456,0.406),(0.229,0.224,0.225)
norm=T.Compose([T.ToTensor(),T.Normalize(MEAN,STD)])
def load(p):
    im=Image.open(p); im=ImageOps.exif_transpose(im).convert('RGB'); return im
evalT=T.Compose([T.Resize(256),T.CenterCrop(224),norm])
trainT=T.Compose([T.RandomResizedCrop(224,scale=(.35,1)),T.RandomHorizontalFlip(),T.RandomVerticalFlip(.3),T.RandomRotation(20),T.ColorJitter(.35,.35,.3,.04),T.RandomApply([T.GaussianBlur(5,(.1,1.8))],.25),norm])
def pddd(path):
    sd=torch.load(path,map_location='cpu',weights_only=True); sd=sd.get('state_dict',sd.get('model',sd)) if isinstance(sd,dict) else sd
    return {k.replace('module.',''):v for k,v in sd.items()}
