import zipfile,random,pathlib,io
import unpack as U
random.seed(9)
J=[('potatoma','Potato Late Blight leaf - Google Search','potato__late_blight',95),('potatoma','Tomato Early Blight Leaf - Google Search','tomato__early_blight',75),('potatoma','Tomato Healthy Leaf - Google Search','tomato__healthy',75),('potatoma','Tomato Late Blight Leaf - Google Search','tomato__late_blight',70),
('peru','Phytophthora','potato__late_blight',110),('peru','Health','potato__healthy',70),('ricebd','Bacterial Leaf Blight','rice__bacterial_blight',150),('ricebd','Brown Spot','rice__brown_spot',120),('ricebd','Healthy Leaf','rice__healthy',190),('ricebd','Tungro Virus','rice__tungro',90),
('mldid','Anthracnose','mango__anthracnose',130),('mldid','Bacterial_Canker','mango__bacterial_canker',110),('mldid','Die_Back','mango__die_back',60),('mldid','Gall_Mid','mango__gall_midge',90),('mldid','healthy','mango__healthy',70),('uci','Bacterial leaf blight','rice__bacterial_blight',25),('uci','Brown spot','rice__brown_spot',22)]
for z,k,c,n in J:
    f=zipfile.ZipFile(f'data/zip/{z}.zip'); ns=sorted(x for x in f.namelist() if pathlib.PurePosixPath(x).parent.name==k and x.lower().endswith(('.jpg','.jpeg','.png')) and 'Advanced_Processed' not in x); random.shuffle(ns)
    for part,(a,b) in {'data/img2':(0,n),'data/newtest':(n,min(len(ns),n+30))}.items():
        U.out=pathlib.Path(part)
        for i,x in enumerate(ns[a:b]):
            try: U.put(f.read(x),c,z,i)
            except Exception as e: print('skip',x[-30:],str(e)[:40])
import collections; print({p:sum(1 for _ in pathlib.Path(p).rglob('*.jpg')) for p in('data/img2','data/newtest')})
