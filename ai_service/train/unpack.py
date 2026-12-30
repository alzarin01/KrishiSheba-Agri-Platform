# picks N photos per class out of the zip files, shrinks them, puts them beside the others
import zipfile,io,random,pathlib,sys,re
from PIL import Image,ImageOps
random.seed(7); N=170; out=pathlib.Path('data/img')
def put(raw,cls,tag,n):
    p=out/cls/f'{tag}_{n}.jpg'
    if p.exists(): return
    im=ImageOps.exif_transpose(Image.open(io.BytesIO(raw))).convert('RGB'); im.thumbnail((640,640)); p.parent.mkdir(parents=True,exist_ok=True); im.save(p,quality=90)
M={'papaya':{'Original Images/Anthracnose':'papaya__anthracnose','Original Images/BacterialSpot':'papaya__bacterial_spot','Original Images/Curl':'papaya__leaf_curl','Original Images/Healthy':'papaya__healthy','Original Images/RingSpot':'papaya__ring_spot'},
'mango':{'Anthracnose':'mango__anthracnose','Bacterial_Canker':'mango__bacterial_canker','Cutting_Weevil':'mango__cutting_weevil','Die_Back':'mango__die_back','Gall_Midge':'mango__gall_midge','Healthy':'mango__healthy','Powdery_Mildew':'mango__powdery_mildew','Sooty_Mould':'mango__sooty_mould'}}
for z,mp in M.items():
    if z not in sys.argv[1:]: continue
    f=zipfile.ZipFile(f'data/zip/{z}.zip')
    for k,c in mp.items():
        ns=[n for n in f.namelist() if n.lower().endswith(('.jpg','.jpeg','.png')) and str(pathlib.PurePosixPath(n).parent).endswith(k)]
        random.shuffle(ns)
        for i,n in enumerate(ns[:N]): put(f.read(n),c,z,i)
    print(z,'ok')
if 'rice' in sys.argv:
    import py7zr
    a=py7zr.SevenZipFile('data/zip/rice.7z'); ns=[n for n in a.getnames() if n.lower().endswith(('.jpg','.jpeg'))]
    import collections; print(collections.Counter(str(pathlib.PurePosixPath(n).parent) for n in ns))
    mp={'Bacterialblight':'rice__bacterial_blight','Blast':'rice__blast','Brownspot':'rice__brown_spot','Tungro':'rice__tungro'}; pick=[]
    for k,c in mp.items():
        q=[n for n in ns if pathlib.PurePosixPath(n).parent.name.lower()==k.lower()]; random.shuffle(q); pick+=[(n,c,i) for i,n in enumerate(q[:N if c.endswith('blight') else 90])]
    a.extract(path='data/zip/rice',targets=[n for n,_,_ in pick]); a.close()
    for n,c,i in pick: put((pathlib.Path('data/zip/rice')/n).read_bytes(),c,'sethy',i)
