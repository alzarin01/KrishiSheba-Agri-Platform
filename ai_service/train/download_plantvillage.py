import json,sys,urllib.request,urllib.parse,pathlib,random,time,concurrent.futures as cf
out=pathlib.Path(sys.argv[1]); random.seed(4); UA={'User-Agent':'leaf-eval/1.0'}; R='spMohanty/PlantVillage-Dataset'
def get(u): return urllib.request.urlopen(urllib.request.Request(u,headers=UA),timeout=60).read()
def tree(ref): return json.loads(get(f'https://api.github.com/repos/{R}/git/trees/{ref}'))['tree']
sha='master'
for p in ('raw','color'): sha=next(t['sha'] for t in tree(sha) if t['path']==p)
M={'Corn_(maize)___Common_rust_':('maize__common_rust',120),'Corn_(maize)___Northern_Leaf_Blight':('maize__leaf_blight',50),'Corn_(maize)___healthy':('maize__healthy',50),'Potato___Early_blight':('potato__early_blight',70),'Potato___Late_blight':('potato__late_blight',70),'Potato___healthy':('potato__healthy',60),'Tomato___Early_blight':('tomato__early_blight',50),'Tomato___Late_blight':('tomato__late_blight',90),'Tomato___Leaf_Mold':('tomato__leaf_mold',120),'Tomato___Septoria_leaf_spot':('tomato__septoria',50),'Tomato___Tomato_mosaic_virus':('tomato__mosaic_virus',120),'Tomato___Spider_mites Two-spotted_spider_mite':('tomato__spider_mites',120)}
jobs=[]
for d in tree(sha):
    if d['path'] in M:
        c,n=M[d['path']]; fs=[t['path'] for t in tree(d['sha'])]; random.shuffle(fs)
        jobs+=[(d['path'],f,c,i) for i,f in enumerate(fs[:n])]
def one(j):
    d,f,c,i=j; p=out/c/f'pv_{i}.jpg'
    if p.exists(): return 1
    try: b=get(f'https://raw.githubusercontent.com/{R}/master/'+urllib.parse.quote(f'raw/color/{d}/{f}')); p.parent.mkdir(parents=True,exist_ok=True); p.write_bytes(b); return 1
    except Exception: return 0
with cf.ThreadPoolExecutor(8) as ex: print(sum(ex.map(one,jobs)),'/',len(jobs))
