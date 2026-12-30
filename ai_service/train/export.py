# Joins the published front part and our trained part, and writes one ONNX file.
import torch,json,copy,numpy as np,onnxruntime as ort
from torch import nn
from feat import front
ck=torch.load('tail3.pt',weights_only=True); cls=ck['cls']; m=front()
class Net(nn.Module):
    def __init__(s):
        super().__init__(); s.stem,s.s0,s.s1,s.s2=m.stem,m.stages[0],m.stages[1],m.stages[2]; s.stage=copy.deepcopy(m.stages[3]); s.norm=copy.deepcopy(m.head.norm); s.fc=nn.Linear(768,len(cls))
    def forward(s,x): return s.fc(s.norm(s.stage(s.s2(s.s1(s.s0(s.stem(x))))).mean((2,3),keepdim=True)).flatten(1))
n=Net(); r=n.load_state_dict(ck['tail'],strict=False); assert not r.unexpected_keys; n.eval()
x=torch.randn(3,3,224,224); torch.onnx.export(n,(x,),'krishi_cnn_fp32.onnx',input_names=['image'],output_names=['logits'],dynamic_axes={'image':{0:'n'},'logits':{0:'n'}},opset_version=17,dynamo=False)
from onnxruntime.quantization import quantize_dynamic,QuantType
quantize_dynamic('krishi_cnn_fp32.onnx','krishi_cnn.onnx',weight_type=QuantType.QInt8,op_types_to_quantize=['MatMul','Gemm'],per_channel=True)
a=n(x).detach().numpy(); 
for f in ('krishi_cnn_fp32.onnx','krishi_cnn.onnx'):
    import os; b=ort.InferenceSession(f).run(None,{'image':x.numpy()})[0]; print(f,round(os.path.getsize(f)/1e6,1),'MB max diff',abs(a-b).max())
json.dump(cls,open('classes_out.json','w'))
