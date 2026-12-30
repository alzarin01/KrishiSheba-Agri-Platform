import zipfile,random,pathlib,collections
import unpack as U
random.seed(7)
f=zipfile.ZipFile('data/zip/chili.zip'); mp={'Bacterial Spot':'chili__bacterial_spot','Cercospora Leaf Spot':'chili__cercospora','Curl Virus':'chili__leaf_curl','Healthy Leaf':'chili__healthy','Nutrition Deficiency':'chili__nutrient_deficiency','White spot':'chili__white_spot'}
for k,c in mp.items():
    ns=[n for n in f.namelist() if pathlib.PurePosixPath(n).parent.name==k and n.lower().endswith(('.jpg','.jpeg','.png'))]; random.shuffle(ns)
    for i,n in enumerate(ns[:170]): U.put(f.read(n),c,'chili',i)
f=zipfile.ZipFile('data/zip/plantdoc.zip')
PD={'Corn Gray leaf spot':'maize__gray_leaf_spot','Corn leaf blight':'maize__leaf_blight','Corn rust leaf':'maize__common_rust','Potato leaf early blight':'potato__early_blight','Potato leaf late blight':'potato__late_blight','Tomato Early blight leaf':'tomato__early_blight','Tomato leaf':'tomato__healthy','Tomato leaf bacterial spot':'tomato__bacterial_spot','Tomato leaf late blight':'tomato__late_blight','Tomato leaf mosaic virus':'tomato__mosaic_virus','Tomato leaf yellow virus':'tomato__leaf_curl','Tomato mold leaf':'tomato__leaf_mold','Tomato Septoria leaf spot':'tomato__septoria','Bell_pepper leaf spot':'chili__bacterial_spot','Bell_pepper leaf':'chili__healthy'}
n=collections.Counter()
for x in f.namelist():
    p=pathlib.PurePosixPath(x)
    if p.suffix.lower() not in('.jpg','.jpeg','.png') or p.parent.name.strip() not in PD: continue
    c=PD[p.parent.name.strip()]; s=p.parent.parent.name; n[s,c]+=1
    try:
        if s=='train': U.put(f.read(x),c,'pd',n[s,c])
        elif s=='test':
            q=U.out; U.out=pathlib.Path('data/pdtest'); U.put(f.read(x),c,'pd',n[s,c]); U.out=q
    except Exception as e: print('skip',x[-40:],str(e)[:50])
print({k[1]:v for k,v in n.items() if k[0]=='test'})
