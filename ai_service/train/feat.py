# Runs the frozen first three stages of the published CNN once per photo and stores the result.
import torch,timm,pathlib,json,random,numpy as np,sys,time
from torch.utils.data import Dataset,DataLoader
from common import *
from timm.models.convnext import checkpoint_filter_fn
V=int(sys.argv[1]) if len(sys.argv)>1 else 4
def split():
    random.seed(11); cls=sorted(d.name for d in pathlib.Path('data/img').iterdir() if len(list(d.iterdir()))>=40); tr,va=[],[]
    for i,c in enumerate(cls):
        fs=sorted(pathlib.Path('data/img',c).iterdir()); random.shuffle(fs); k=max(12,len(fs)//7)
        va+=[(str(f),i) for f in fs[:k]]; tr+=[(str(f),i) for f in fs[k:]]
    return cls,tr,va
class D(Dataset):
    def __init__(s,items): s.i=items
    def __len__(s): return len(s.i)
    def __getitem__(s,k):
        f,y,aug=s.i[k]
        try: im=load(f)
        except Exception: im=Image.new('RGB',(256,256))
        return (trainT if aug else evalT)(im),y
def front():
    m=timm.create_model('convnext_tiny',pretrained=False,num_classes=120); m.load_state_dict(checkpoint_filter_fn(pddd('w/convnext_tiny-model-89.pth'),m)); m.eval()
    return m
if __name__=='__main__':
    cls,tr,va=split(); json.dump(cls,open('classes.json','w')); print(len(cls),'classes',len(tr),len(va),flush=True); m=front()
    f=lambda x:m.stages[2](m.stages[1](m.stages[0](m.stem(x))))
    for name,items in (('va',[(a,b,0) for a,b in va]),('tr',[(a,b,v) for v in range(V+1) for a,b in tr])):
        n=len(items); X=np.lib.format.open_memmap(f'{name}_x.npy','w+',np.float16,(n,384,14,14)); Y=np.array([i[1] for i in items]); np.save(f'{name}_y.npy',Y); p=0; t=time.time()
        with torch.inference_mode():
            for x,_ in DataLoader(D(items),32,num_workers=2):
                o=f(x).half().numpy(); X[p:p+len(o)]=o; p+=len(o)
                if p%3200==0: print(name,p,n,round(time.time()-t),'s',flush=True)
        X.flush()
    print('done')
