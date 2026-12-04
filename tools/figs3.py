import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from matplotlib.patches import FancyBboxPatch
plt.rcParams["font.family"]="DejaVu Sans"
cols=[("CONSTATADO","Varios ensayos; recomendado","#3C8D5A",
 ["Regularidad de sueño y comidas","Ejercicio aeróbico y de fuerza","Relajación y biofeedback","Terapia cognitivo-conductual","Magnesio y riboflavina (B2)","Frío local en el ataque","Cefaly, Nerivio, gammaCore","Tratamiento precoz del ataque","Preventivos y anti-CGRP"]),
("PROMETEDOR","Algún ensayo favorable; falta confirmar","#E0B43A",
 ["Yoga y tai chi","Coenzima Q10, melatonina","Dieta rica en omega-3","Estímulo vagal en la oreja (taVNS)","Luz verde","Acupresión PC6 (náusea)","Masaje terapéutico","Bloqueos nerviosos (en consulta)","Aplicaciones de biofeedback"]),
("DUDOSO","Evidencia escasa o de baja calidad","#D9822B",
 ["Ventosas (cupping)","Fotobiomodulación, luz roja","Aceites de CBD de tienda","Punción seca, osteopatía","Magnesio en la piel (sprays)","Gafas «anti-luz azul» genéricas","Pistolas de masaje","Kinesiotape","Dieta cetogénica sin control"]),
("CHISME","Sin pruebas, o refutado","#B03A2E",
 ["Piercing daith","Pulseras magnéticas, de cobre","Collares de ámbar","Parches «energéticos»","Bioresonancia, test de IgG","Homeopatía, reiki","Detox y «limpiezas»","Sueros de vitaminas, ozono","Agua alcalina"])]
fig,ax=plt.subplots(figsize=(13,7.2),dpi=200); fig.subplots_adjust(left=0.01,right=0.99,top=0.98,bottom=0.05); ax.set_xlim(0,4); ax.set_ylim(0,10.6); ax.axis("off")
ax.text(0.02,10.3,"El semáforo de los remedios: qué funciona, qué promete y qué es chisme",fontsize=13.5,color="#1F3A5F",fontweight="bold")
for i,(t,sub,c,items) in enumerate(cols):
    x=i+0.04
    ax.add_patch(FancyBboxPatch((x,8.7),0.92,1.15,boxstyle="round,pad=0.01,rounding_size=0.05",fc=c,ec="none"))
    ax.text(x+0.46,9.5,t,ha="center",va="center",fontsize=13,color="white",fontweight="bold")
    ax.text(x+0.46,9.0,sub,ha="center",va="center",fontsize=7.8,color="white")
    ax.add_patch(FancyBboxPatch((x,0.3),0.92,8.25,boxstyle="round,pad=0.01,rounding_size=0.05",fc=c,alpha=0.12,ec="none"))
    for j,it in enumerate(items):
        ax.text(x+0.05,8.0-j*0.85,"• "+it,fontsize=8.6,color="#222",va="center")
fig.text(0.01,0.01,"Clasificación orientativa del libro según la evidencia disponible a finales de 2026 (detalle y fuentes en los capítulos 41-56). «Dudoso» no significa peligroso, ni «prometedor» recomendado de rutina.",fontsize=7.5,color="#555")
plt.savefig("/home/claude/book/img/fig_semaforo.png",bbox_inches="tight"); plt.close()
print("ok")
