import json,urllib.request,sys,random,pathlib,concurrent.futures as cf,time,io
from PIL import Image
out=pathlib.Path(sys.argv[1]); random.seed(7); N=140
UA={'User-Agent':'dataset-lookup/1.0','Accept':'*/*'}
def g(u,t=120):
    for i in range(4):
        try: return urllib.request.urlopen(urllib.request.Request(u,headers=UA),timeout=t).read()
        except Exception as e: err=e; time.sleep(3*(i+1))
    raise err
# dataset -> version, {folder path end: class}
P={('znsxdctwtt',1):{'White Background /Brown Spot':'rice__brown_spot','Field Background  /Browon Spot':'rice__brown_spot','White Background /Leaf Scaled':'rice__leaf_scald','Field Background  /Leaf Scaled':'rice__leaf_scald','White Background /Rice Blast':'rice__blast','Field Background  /Rice Blast':'rice__blast','White Background /Rice Tungro':'rice__tungro','Field Background  /Rice Turgro':'rice__tungro','White Background /Shath Blight':'rice__sheath_blight','Field Background  /Sheath Blight':'rice__sheath_blight'},
('9tb7k297ff',1):{'OriginalSet/cordana':'banana__cordana','OriginalSet/healthy':'banana__healthy','OriginalSet/pestalotiopsis':'banana__pestalotiopsis','OriginalSet/sigatoka':'banana__sigatoka'},
('ptz377bwb8',1):{'Bacteria':'potato__bacterial_wilt','Fungi':'potato__early_blight','Healthy':'potato__healthy','Pest':'potato__pest','Phytopthora':'potato__late_blight','Virus':'potato__virus'},
('jttrv2w27r',2):{'Bacteiral Spot':'tomato__bacterial_spot','Early Blight':'tomato__early_blight','Tomato Dataset/Healthy':'tomato__healthy','Late Blight':'tomato__late_blight','Leaf Miner Flies':'tomato__leaf_miner','Magnesium Deficiency':'tomato__magnesium_deficiency','Yellow Leaf Curl Virus':'tomato__leaf_curl'},
('n67gctmjyj',3):{'Eggplant begomovirus':'brinjal__mosaic_virus','Eggplant Cercopora leaf spot':'brinjal__cercospora','Eggplant fresh leaf':'brinjal__healthy','Eggplant verticillium wilt':'brinjal__verticillium_wilt','Tomato Fresh leaf':'tomato__healthy','Tomato leaf curl virus':'tomato__leaf_curl','Tomato Bacterial spot':'tomato__bacterial_spot','Tomato spotted wilt':'tomato__spotted_wilt','Cauliflower/Black Rot':'cauliflower__black_rot','Cauliflower/Downy mildew':'cauliflower__downy_mildew','Cauliflower/Fresh leaf':'cauliflower__healthy','Bitter Gourd/Downey mildew':'bitter_gourd__downy_mildew','Bitter Gourd/Fresh leaf':'bitter_gourd__healthy','Bitter Gourd/Fusarium wilt':'bitter_gourd__fusarium_wilt','Bitter Gourd/Mosaic virus':'bitter_gourd__mosaic_virus','Cucumber/Anthracnose lesions':'cucumber__anthracnose','Cucumber/Downy mildew':'cucumber__downy_mildew','Cucumber/Fresh leaf':'cucumber__healthy','Bottle gourd/Anthracnose':'bottle_gourd__anthracnose','Bottle gourd/Downey mildew':'bottle_gourd__downy_mildew','Bottle gourd/Fresh leaf':'bottle_gourd__healthy'},
('bwh3zbpkpv',1):{'Raw Data/CCMT Dataset/Maize/fall armyworm':'maize__fall_armyworm','Raw Data/CCMT Dataset/Maize/healthy':'maize__healthy','Raw Data/CCMT Dataset/Maize/leaf blight':'maize__leaf_blight','Raw Data/CCMT Dataset/Maize/leaf spot':'maize__gray_leaf_spot','Raw Data/CCMT Dataset/Maize/streak virus':'maize__streak_virus','Raw Data/CCMT Dataset/Tomato/septoria leaf spot':'tomato__septoria'}}
def one(a):
    f,cls,tag=a; p=out/cls/f"{tag}_{f['id'][:12]}.jpg"
    if p.exists(): return 1
    try: im=Image.open(io.BytesIO(g(f['content_details']['download_url']))).convert('RGB'); im.thumbnail((640,640)); p.parent.mkdir(parents=True,exist_ok=True); im.save(p,quality=90); return 1
    except Exception as e: return 0
api='https://data.mendeley.com/public-api/datasets/'
P.pop(('znsxdctwtt',1))
for (id,v),mp in P.items():
    fo=json.loads(g(f'{api}{id}/folders/{v}')); nm={f['id']:f for f in fo}; todo=[]
    for f in fo:
        p=f['name']; q=f
        while q.get('parent_id') in nm: q=nm[q['parent_id']]; p=q['name']+'/'+p
        c=next((c for k,c in mp.items() if p.endswith(k) and (k!='Pest' or p=='Pest')),None)
        if not c: continue
        fs=[x for x in json.loads(g(f"{api}{id}/files?folder_id={f['id']}&version={v}")) if x['filename'].lower().endswith(('.jpg','.jpeg','.png'))]
        random.shuffle(fs); n=N//2 if id=='znsxdctwtt' else N
        todo+=[(x,c,id) for x in fs[:n]]
    with cf.ThreadPoolExecutor(16) as ex: ok=sum(ex.map(one,todo))
    print(id,ok,'/',len(todo),flush=True)
