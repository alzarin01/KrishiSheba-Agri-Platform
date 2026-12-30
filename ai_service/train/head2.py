# Trains the last stage and a new classifier for our own list of diseases.
import torch,json,numpy as np,time,copy,sys
from torch import nn
from feat import front
torch.manual_seed(3); cls=json.load(open('classes.json')); K=len(cls); m=front()
class Tail(nn.Module):
    def __init__(s):
        super().__init__(); s.stage=copy.deepcopy(m.stages[3]); s.norm=copy.deepcopy(m.head.norm); s.drop=nn.Dropout(.3); s.fc=nn.Linear(768,K)
    def forward(s,x): return s.fc(s.drop(s.norm(s.stage(x).mean((2,3),keepdim=True)).flatten(1)))
t=Tail(); X=np.load('tr_x.npy',mmap_mode='r'); Y=torch.tensor(np.load('tr_y.npy')).long(); VX=np.load('va_x.npy',mmap_mode='r'); VY=torch.tensor(np.load('va_y.npy')).long()
# leave out the mixed 'Fungi' folder that had been taken for early blight
from feat import split; _c,_tr,_va=split(); assert _c==cls
bad=lambda f:'potato__early_blight' in f and 'ptz377' in f
kt=torch.tensor([i for i,(f,_) in enumerate(_tr*3) if not bad(f)]); kv=np.array([i for i,(f,_) in enumerate(_va) if not bad(f)]); VY=VY[torch.tensor(kv)]
t.load_state_dict(torch.load('tail_e2.pt',weights_only=True)['tail'])
print('left out',len(Y)-len(kt),flush=True)
w=1/torch.bincount(Y[kt],minlength=K).float().clamp(min=1); w=w/w.mean(); E=int(sys.argv[1]); B=48; steps=E*(len(kt)//B)
o=torch.optim.AdamW([{'params':[*t.stage.parameters(),*t.norm.parameters()],'lr':1e-4},{'params':t.fc.parameters(),'lr':1e-3}],weight_decay=.05)
s=torch.optim.lr_scheduler.OneCycleLR(o,[8e-5,8e-4],total_steps=steps,pct_start=.15); L=nn.CrossEntropyLoss(weight=w.sqrt(),label_smoothing=.1)
def ev():
    t.eval(); q=[]
    with torch.inference_mode():
        for i in range(0,len(VY),64): q.append(t(torch.from_numpy(VX[kv[i:i+64]].astype('float32'))))
    q=torch.cat(q); return (q.argmax(1)==VY).float().mean().item(),q
best=0
for e in range(E):
    t.train(); P=kt[torch.randperm(len(kt))]; tm=time.time(); ls=0; nb=len(kt)//B
    for i in range(nb):
        b=P[i*B:(i+1)*B].sort().values.numpy(); x=torch.from_numpy(X[b].astype('float32')); y=Y[b]
        lam=np.random.beta(.3,.3) if np.random.rand()<.4 else 1; r=torch.randperm(len(y)); z=t(lam*x+(1-lam)*x[r] if lam<1 else x); l=lam*L(z,y)+(1-lam)*L(z,y[r]) if lam<1 else L(z,y)
        o.zero_grad(); l.backward(); nn.utils.clip_grad_norm_(t.parameters(),1.); o.step(); s.step(); ls+=l.item()
        if i==20: print('eta/epoch',round((time.time()-tm)/21*nb),'s',flush=True)
    a,q=ev(); print('epoch',e,'loss',round(ls/nb,3),'val',round(a,4),round(time.time()-tm),'s',flush=True)
    if a>=best: best=a; torch.save({'tail':t.state_dict(),'cls':cls},'tail.pt'); torch.save(q,'va_q.pt')
print('best',best)
