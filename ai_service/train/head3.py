# Continues training with photos from more sources; adds the class rice__healthy.
import torch,json,numpy as np,time
from torch import nn
from feat import split
import types,sys
src=open('head.py').read().split("t=Tail()")[0].replace("json.load(open('classes.json'))","json.load(open('classes3.json'))"); exec(src)
old=json.load(open('classes.json')); mp=torch.tensor([cls.index(c) for c in old]); t=Tail(); sd=torch.load('tail.pt',weights_only=True)['tail']; o_w,o_b=sd.pop('fc.weight'),sd.pop('fc.bias'); t.load_state_dict(sd,strict=False)
with torch.no_grad(): t.fc.weight.zero_(); t.fc.bias.fill_(o_b.mean()); t.fc.weight[mp]=o_w; t.fc.bias[mp]=o_b
_c,_tr,_va=split(); bad=lambda f:'potato__early_blight' in f and 'ptz377' in f; n0=len(_tr)
X1=np.load('tr_x.npy',mmap_mode='r'); Y1=mp[torch.tensor(np.load('tr_y.npy')).long()]; X2=np.load('tr2_x.npy',mmap_mode='r'); Y2=torch.tensor(np.load('tr2_y.npy')).long()
k1=torch.tensor([i for i in range(n0,3*n0) if not bad(_tr[i%n0][0])]); VX=np.load('va_x.npy',mmap_mode='r'); kv=np.array([i for i,(f,_) in enumerate(_va) if not bad(f)]); VY=mp[torch.tensor(np.load('va_y.npy')).long()][torch.tensor(kv)]
I=torch.cat([k1,torch.arange(len(Y2)).repeat(2)+10**7]); YA=torch.cat([Y1[k1],Y2.repeat(2)]); w=1/torch.bincount(YA,minlength=K).float().clamp(min=1); w=w/w.mean(); L=nn.CrossEntropyLoss(weight=w.sqrt(),label_smoothing=.1)
B=48; nb=len(I)//B; o=torch.optim.AdamW([{'params':[*t.stage.parameters(),*t.norm.parameters()]},{'params':t.fc.parameters()}],lr=1e-4,weight_decay=.05); s=torch.optim.lr_scheduler.OneCycleLR(o,[1e-4,1e-3],total_steps=nb,pct_start=.15); P=torch.randperm(len(I)); tm=time.time(); t.train(); print(len(I),flush=True)
for i in range(nb):
    j=P[i*B:(i+1)*B]; id=I[j]; a=id<10**7; ia,ib=id[a].numpy(),(id[~a]-10**7).numpy(); x=torch.from_numpy(np.concatenate([X1[ia],X2[ib]]).astype('float32')); y=torch.cat([YA[j][a],YA[j][~a]])
    lam=np.random.beta(.3,.3) if np.random.rand()<.4 else 1; r=torch.randperm(len(y)); z=t(lam*x+(1-lam)*x[r] if lam<1 else x); l=lam*L(z,y)+(1-lam)*L(z,y[r]) if lam<1 else L(z,y)
    o.zero_grad(); l.backward(); nn.utils.clip_grad_norm_(t.parameters(),1.); o.step(); s.step()
    if i==20: print('eta',round((time.time()-tm)/21*nb),'s',flush=True)
t.eval(); q=[]
with torch.inference_mode():
    for i in range(0,len(kv),64): q.append(t(torch.from_numpy(VX[kv[i:i+64]].astype('float32'))))
print('val',round((torch.cat(q).argmax(1)==VY).float().mean().item(),4),round(time.time()-tm),'s'); torch.save({'tail':t.state_dict(),'cls':cls},'tail3.pt'); print('best done')
