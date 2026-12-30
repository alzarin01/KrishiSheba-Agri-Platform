import torch,json,numpy as np,pathlib
from torch.utils.data import DataLoader
from common import *; from feat import D,front
if __name__=='__main__':
    cls=sorted(json.load(open('classes.json'))+['rice__healthy']); json.dump(cls,open('classes3.json','w')); it=[(str(f),cls.index(f.parent.name),v) for v in range(3) for f in sorted(pathlib.Path('data/img2').rglob('*.jpg'))]
    m=front(); X=np.lib.format.open_memmap('tr2_x.npy','w+',np.float16,(len(it),384,14,14)); np.save('tr2_y.npy',np.array([i[1] for i in it])); p=0
    with torch.inference_mode():
        for x,_ in DataLoader(D(it),32,num_workers=2): o=m.stages[2](m.stages[1](m.stages[0](m.stem(x)))).half().numpy(); X[p:p+len(o)]=o; p+=len(o)
    X.flush(); print('done',len(it),len(cls))
