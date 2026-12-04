import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from matplotlib.patches import FancyBboxPatch, FancyArrowPatch
plt.rcParams["font.family"]="DejaVu Sans"
NAVY="#1F3A5F"; RED="#B03A2E"; GRAY="#8A96A3"; TEAL="#2A7F8E"; ORANGE="#D9822B"; PURPLE="#6C4A9E"; GREEN="#3C8D5A"

# 1. Efficacy vs placebo
data=[("Erenumab 140 mg\n(STRIVE, ME)",50.0,26.6),("Galcanezumab 120 mg\n(EVOLVE-1, ME)",62.3,38.6),
("Fremanezumab mensual\n(HALO-EM, ME)",47.7,27.9),("Eptinezumab 300 mg IV\n(PROMISE-1, ME)",56.3,37.4),
("Atogepant 60 mg/día\n(ADVANCE, ME)",60.8,29.0),("Rimegepant 75 mg/48 h\n(Croop 2021, ME)",49.1,41.5)]
fig,ax=plt.subplots(figsize=(10,6),dpi=200)
y=range(len(data))[::-1]
for yi,(n,d,p) in zip(y,data):
    ax.barh(yi+0.2,d,0.38,color=NAVY); ax.barh(yi-0.2,p,0.38,color=GRAY)
    ax.text(d+1,yi+0.2,f"{d:.0f} %",va="center",fontsize=9,color=NAVY,fontweight="bold")
    ax.text(p+1,yi-0.2,f"{p:.0f} %",va="center",fontsize=9,color="#555")
    ax.text(72,yi,f"+{d-p:.0f} pp",va="center",fontsize=9,color=RED,fontweight="bold")
ax.set_yticks(list(y)); ax.set_yticklabels([d[0] for d in data],fontsize=9)
ax.set_xlim(0,80); ax.set_xlabel("Pacientes con ≥50 % de reducción de días de migraña al mes (%)")
ax.spines[["top","right"]].set_visible(False)
from matplotlib.patches import Patch
ax.legend(handles=[Patch(color=NAVY,label="Fármaco"),Patch(color=GRAY,label="Placebo")],loc="upper center",bbox_to_anchor=(0.45,-0.1),ncol=2,frameon=False,fontsize=9)
ax.set_title("La eficacia real se mide frente a placebo\nTasa de respondedores en ensayos pivotales de prevención (migraña episódica)",fontsize=11,color=NAVY,loc="left")
ax.text(72,len(data)-0.4,"Ganancia\nterapéutica",fontsize=8,color=RED,ha="left")
fig.text(0.01,0.01,"ME: migraña episódica; pp: puntos porcentuales. Cifras aproximadas de las publicaciones pivotales; no son comparables directamente entre sí (poblaciones y diseños distintos).",fontsize=7,color="#555")
plt.tight_layout(rect=(0,0.05,1,1)); plt.savefig("img/fig_eficacia_placebo.png"); plt.close()

# 2. Triggers Kelman 2007
tr=[("Estrés",79.7),("Menstruación (mujeres)",65.1),("Ayuno / saltarse comidas",57.3),("Cambios de tiempo",53.2),
("Alteraciones del sueño",49.8),("Perfumes u olores",43.7),("Dolor cervical",38.4),("Luces",38.1),("Alcohol",37.8),
("Humo",35.7),("Dormir hasta tarde",32.0),("Calor",30.3),("Alimentos",26.9),("Ejercicio",22.1)]
fig,ax=plt.subplots(figsize=(9,6),dpi=200)
ys=range(len(tr))[::-1]
cols=[RED if v>=50 else TEAL for _,v in tr]
ax.barh(list(ys),[v for _,v in tr],color=cols)
for yi,(n,v) in zip(ys,tr): ax.text(v+1,yi,f"{v:.0f} %",va="center",fontsize=9)
ax.set_yticks(list(ys)); ax.set_yticklabels([n for n,_ in tr],fontsize=9); ax.set_xlim(0,90)
ax.spines[["top","right"]].set_visible(False)
ax.set_xlabel("% de pacientes que lo señalan como desencadenante (al menos ocasional)")
ax.set_title("Desencadenantes percibidos por 1.207 pacientes de una unidad de cefaleas\n(Kelman, Cephalalgia 2007)",fontsize=11,color=NAVY,loc="left")
fig.text(0.01,0.01,"Percepción del paciente, no causalidad demostrada: parte de estos “desencadenantes” son en realidad síntomas del pródromo (p. ej., fotosensibilidad, antojos).",fontsize=7,color="#555")
plt.tight_layout(rect=(0,0.03,1,1)); plt.savefig("img/fig_desencadenantes.png"); plt.close()

# 3. Signaling diagram
fig,ax=plt.subplots(figsize=(11,6.5),dpi=200); ax.set_xlim(0,11); ax.set_ylim(0,6.5); ax.axis("off")
def box(x,y,w,h,t,c,fs=9,tc="white"):
    ax.add_patch(FancyBboxPatch((x,y),w,h,boxstyle="round,pad=0.04,rounding_size=0.12",fc=c,ec="none"))
    ax.text(x+w/2,y+h/2,t,ha="center",va="center",fontsize=fs,color=tc,wrap=True)
def arr(x1,y1,x2,y2,c="#444"):
    ax.add_patch(FancyArrowPatch((x1,y1),(x2,y2),arrowstyle="-|>",mutation_scale=14,color=c,lw=1.4))
ax.text(0.1,6.2,"Transmisión celular en la migraña: tres mensajeros, dos segundos mensajeros, un destino común",fontsize=12,color=NAVY,fontweight="bold")
box(0.3,4.6,2.6,0.9,"CGRP\n(fibra C trigeminal)",RED)
box(4.2,4.6,2.6,0.9,"PACAP\n(trigémino, parasimpático)",ORANGE)
box(8.1,4.6,2.6,0.9,"Óxido nítrico (NO)\n(endotelio, neuronas)",PURPLE)
box(0.3,3.3,2.6,0.8,"Receptor CGRP\nCLR + RAMP1 (y AMY1)",NAVY)
box(4.2,3.3,2.6,0.8,"Receptor PAC1\n(y VPAC1/VPAC2)",NAVY)
box(8.1,3.3,2.6,0.8,"Guanilato ciclasa\nsoluble",NAVY)
for x in (1.6,5.5,9.4): arr(x,4.6,x,4.12)
box(1.8,2.0,3.6,0.8,"Proteína Gs → adenilato ciclasa\n↑ AMPc → PKA",TEAL)
box(7.2,2.0,3.0,0.8,"↑ GMPc → PKG",TEAL)
arr(1.6,3.3,2.8,2.82); arr(5.5,3.3,4.4,2.82); arr(9.4,3.3,8.8,2.82)
box(3.0,0.55,5.2,0.95,"Apertura de canales de potasio (KATP y BKCa)\nen músculo liso arterial y nociceptores",RED,fs=10)
arr(3.6,2.0,4.6,1.52); arr(8.7,2.0,6.8,1.52)
ax.text(8.4,1.15,"→ vasodilatación\n→ sensibilización\n    del nociceptor\n→ DOLOR",fontsize=9,color=RED,va="center")
ax.text(0.2,1.0,"Bloqueos clínicos:\n• anticuerpos anti-CGRP\n  y anti-receptor\n• gepantes (receptor)\n• anti-PACAP (en ensayo)",fontsize=8,color="#333",va="center")
fig.text(0.01,0.01,"Modelo de convergencia propuesto por Ashina y colaboradores: sustancias que abren canales de K+ (p. ej., levcromakalim) provocan migraña en pacientes. Esquema simplificado.",fontsize=7,color="#555")
plt.savefig("img/fig_senalizacion.png",bbox_inches="tight"); plt.close()

# 4. Timeline
ev=[(-150,"Areteo de Capadocia\ndescribe la «heterocrania»"),(1672,"Thomas Willis:\nteoría vascular"),(1938,"Graham y Wolff:\nla ergotamina\ncontrae arterias"),
(1944,"Leão describe la\ndepresión cortical\npropagada"),(1979,"Moskowitz: sistema\ntrigeminovascular"),(1988,"1ª clasificación\nIHS; sumatriptán\nen ensayos"),
(1990,"Goadsby y Edvinsson:\nCGRP elevado\nen el ataque"),(1993,"Sumatriptán\nllega a Europa"),(2018,"1er anticuerpo\nanti-CGRP (erenumab)"),
(2020,"Gepantes y\nditanes"),(2026,"Anti-PACAP\nsupera fase IIb")]
fig,ax=plt.subplots(figsize=(12,4),dpi=200); ax.axis("off"); ax.set_xlim(-0.8,len(ev)-0.2); ax.set_ylim(-2,2)
ax.plot([-0.4,len(ev)-0.6],[0,0],color=NAVY,lw=2)
for i,(yr,t) in enumerate(ev):
    up= i%2==0
    ax.plot(i,0,"o",color=RED,ms=7); ax.plot([i,i],[0,0.5 if up else -0.5],color=GRAY,lw=1)
    ax.text(i,0.18 if up else -0.18,("s. II" if yr<0 else str(yr)),ha="center",va="bottom" if up else "top",fontsize=8,color=RED,fontweight="bold")
    ax.text(i,0.6 if up else -0.6,t,ha="center",va="bottom" if up else "top",fontsize=7.5,color="#222")
ax.set_title("Dos mil años entendiendo la migraña",fontsize=12,color=NAVY,loc="left")
plt.savefig("img/fig_historia.png",bbox_inches="tight"); plt.close()
print("ok")
