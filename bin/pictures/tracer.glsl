#version 300 es
precision highp float; precision highp int; precision highp sampler2D;
uniform sampler2D prev; uniform int frame; uniform vec2 res;
uniform sampler2D t0,t1,t2,t3;
uniform int lset;
out vec4 outc;
#define PI 3.14159265
uint seed;
uint pcg(){ seed=seed*747796405u+2891336453u; uint w=((seed>>((seed>>28u)+4u))^seed)*277803737u; return (w>>22u)^w; }
float rnd(){ return float(pcg())/4294967296.0; }
float hash(vec2 p){ return fract(sin(dot(p,vec2(127.1,311.7)))*43758.5453); }
float vn(vec2 p){ vec2 i=floor(p),f=fract(p); f=f*f*(3.-2.*f); return mix(mix(hash(i),hash(i+vec2(1,0)),f.x),mix(hash(i+vec2(0,1)),hash(i+vec2(1,1)),f.x),f.y); }
float fbm(vec2 p){ float s=0.,a=.5; for(int i=0;i<5;i++){ s+=a*vn(p); p=p*2.03+17.; a*=.5; } return s; }
mat2 rot(float a){ float c=cos(a),s=sin(a); return mat2(c,-s,s,c); }
float smin(float a,float b,float k){ float h=max(k-abs(a-b),0.)/k; return min(a,b)-h*h*k*.25; }
float box(vec3 p,vec3 b,float r){ vec3 q=abs(p)-b+r; return length(max(q,0.))+min(max(q.x,max(q.y,q.z)),0.)-r; }
float box2(vec2 p,vec2 b){ vec2 q=abs(p)-b; return length(max(q,0.))+min(max(q.x,q.y),0.); }
float rbox2(vec2 p,vec2 b,float r){ return box2(p,b-r)-r; }
float ext(float d,float h,float r){ vec2 w=vec2(d,h)+r; return min(max(w.x,w.y),0.)+length(max(w,0.))-r; }
float cyl(vec3 p,float R,float h,float r){ return ext(length(p.xz)-R,abs(p.y)-h,r); }
float sweep(vec3 p,float zb,float R){ float a=p.y,b=p.z-zb; vec2 q=vec2(R-b,R-a); if(a<R&&b<R) return R-length(max(q,0.)); return min(a,b); }
struct Light{ vec3 c,u,v; float e; };
Light aim(vec3 c,vec3 to,float hw,float hh,float e){ vec3 n=normalize(to-c),u=normalize(cross(vec3(0,1,0),n)),v=cross(n,u); return Light(c,u*hw,v*hh,e); }
struct Mat{ float a,f0,r; };
//SCENE
vec3 nrm(vec3 p,float e){ vec2 h=vec2(1,-1)*e; return normalize(h.xyy*map(p+h.xyy)+h.yyx*map(p+h.yyx)+h.yxy*map(p+h.yxy)+h.xxx*map(p+h.xxx)); }
float march(vec3 o,vec3 d,float tm){ float t=0.; for(int i=0;i<200;i++){ float h=map(o+d*t); if(h<EPS*.5) return t; t+=h; if(t>tm) return -1.; } return t; }
bool shadow(vec3 o,vec3 d,float tm){ float t=0.; for(int i=0;i<110;i++){ float h=map(o+d*t); if(h<EPS*.25) return true; t+=max(h,EPS*.5); if(t>tm) return false; } return false; }
vec3 cosdir(vec3 n){ float u=rnd()*2.*PI,z=rnd()*2.-1.; vec3 s=vec3(sqrt(1.-z*z)*cos(u),sqrt(1.-z*z)*sin(u),z); return normalize(n+s*.9999); }
float emitted(vec3 o,vec3 d,float tm){ float s=0.; for(int i=0;i<NL;i++){ Light L=light(i); vec3 n=normalize(cross(L.u,L.v)); float dn=dot(d,n); if(dn<0.){ float t=dot(L.c-o,n)/dn; if(t>0.&&t<tm){ vec3 q=o+d*t-L.c; if(abs(dot(q,L.u))<dot(L.u,L.u)&&abs(dot(q,L.v))<dot(L.v,L.v)) s+=L.e; } } } return s; }
float trace(vec3 o,vec3 d){
  float T=1.,C=0.; bool spec=false;
  for(int b=0;b<6;b++){
    float t=march(o,d,60.);
    if(spec) C+=T*min(emitted(o,d,t<0.?1e9:t),SPECCLAMP);
    if(t<0.){ C+=T*env(d); break; }
    vec3 p=o+d*t; vec3 n=nrm(p,EPS); n=bump(p,n); if(dot(n,d)>0.) n=normalize(n-d*dot(n,d)*1.01);
    Mat m=mat(p,n); C+=T*glow(p,n);
    float F=m.f0+(1.-m.f0)*pow(1.-max(-dot(d,n),0.),5.)*(1.-m.r)*step(1e-4,m.f0);
    vec3 po=p+n*EPS*2.;
    if(rnd()<F){ vec3 r=reflect(d,n); d=normalize(r+m.r*m.r*(cosdir(n)-n)); if(dot(d,n)<=0.) d=reflect(-normalize(r),n)*-1.; spec=true; o=po; continue; }
    T*=m.a; spec=false;
    for(int i=0;i<NL;i++){ Light L=light(i); vec3 q=L.c+L.u*(rnd()*2.-1.)+L.v*(rnd()*2.-1.); vec3 w=q-po; float dd=dot(w,w),dl=sqrt(dd); w/=dl; float cn=dot(n,w); if(cn<=0.) continue; vec3 ln=cross(L.u,L.v); float ar=4.*length(ln); float cl=-dot(normalize(ln),w); if(cl<=0.) continue; float g=gobo(po,w,i); if(g<=0.) continue; if(!shadow(po,w,dl-.01)) C+=T*L.e*g*cn*cl*ar/(dd*PI); }
    d=cosdir(n); o=po;
    if(b>1){ float q=max(T,.05); if(rnd()>q) break; T/=q; }
  }
  return C;
}
void main(){
  seed=uint(gl_FragCoord.x)*1973u+uint(gl_FragCoord.y)*9277u+uint(frame)*26699u+1u; pcg(); pcg();
  vec2 j=vec2(rnd()+rnd(),rnd()+rnd())-1.;
  vec2 uv=(gl_FragCoord.xy+j*.75-.5*res+.0)/res.y*2.;
  vec3 ro,ta; float fl,ap,fd,roll; cam(ro,ta,fl,ap,fd,roll);
  vec3 w=normalize(ta-ro),u=normalize(cross(w,vec3(sin(roll),cos(roll),0.))),v=cross(u,w);
  vec3 d=normalize(uv.x*u+uv.y*v+fl*w);
  if(ap>0.){ float a=rnd()*2.*PI,r=sqrt(rnd())*ap; vec3 f=ro+d*(fd/dot(d,w)); ro+=u*cos(a)*r+v*sin(a)*r; d=normalize(f-ro); }
  float c=trace(ro,d); if(!(c<1e4)) c=0.;
  c=min(c,12.);
  outc=vec4(texelFetch(prev,ivec2(gl_FragCoord.xy),0).r+c,0,0,1);
}
