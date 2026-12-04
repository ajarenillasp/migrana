import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from matplotlib.patches import Ellipse, FancyBboxPatch, FancyArrowPatch, Circle, Rectangle, Polygon
plt.rcParams["font.family"]="DejaVu Sans"
NAVY="#1F3A5F"; RED="#B03A2E"; GRAY="#8A96A3"; TEAL="#2A7F8E"; ORANGE="#D9822B"; GREEN="#3C8D5A"; SKIN="#F3E3D3"; EDGE="#9C7B62"
out="/home/claude/book/img/"

# 1. Acupressure / self-massage map
fig,axs=plt.subplots(1,3,figsize=(13,5.6),dpi=200)
for a in axs: a.set_xlim(0,10); a.set_ylim(0,10); a.axis("off"); a.set_aspect("equal")
# front head
a=axs[0]; a.set_title("Cabeza (de frente)",color=NAVY,fontsize=11)
a.add_patch(Ellipse((5,5.6),5.2,6.6,fc=SKIN,ec=EDGE,lw=2))
a.add_patch(Rectangle((4.1,1.2),1.8,1.3,fc=SKIN,ec=EDGE,lw=2))
a.plot([3.5,4.4],[6.4,6.5],color=EDGE,lw=2); a.plot([5.6,6.5],[6.5,6.4],color=EDGE,lw=2)
a.add_patch(Ellipse((3.95,5.9),0.8,0.35,fc="white",ec=EDGE)); a.add_patch(Ellipse((6.05,5.9),0.8,0.35,fc="white",ec=EDGE))
a.plot([5,4.8,5.2],[5.6,4.5,4.4],color=EDGE); a.plot([4.3,5.7],[3.6,3.6],color=EDGE,lw=2)
pts=[(5,6.55,"Yintang\n(entrecejo)","right"),(2.75,6.0,"Taiyang\n(sien)","left"),(7.25,6.0,"",None),(3.1,3.9,"Masetero\n(masaje)","left"),(6.9,3.9,"",None)]
for x,y,t,side in pts:
    a.add_patch(Circle((x,y),0.22,fc=RED,ec="white",lw=1.2))
a.annotate("Yintang (entrecejo)",(5,6.55),(5.3,8.9),fontsize=8.5,arrowprops=dict(arrowstyle="-",color="#555"),ha="center")
a.annotate("Taiyang (sienes):\ncírculos suaves",(2.75,6.0),(0.2,8.2),fontsize=8.5,arrowprops=dict(arrowstyle="-",color="#555"))
a.annotate("Músculo masetero:\nmasaje si aprietas\nlos dientes",(3.1,3.9),(0.1,1.6),fontsize=8.5,arrowprops=dict(arrowstyle="-",color="#555"))
a.add_patch(Ellipse((2.9,7.4),1.0,1.6,fc=TEAL,alpha=0.25,ec="none")); a.add_patch(Ellipse((7.1,7.4),1.0,1.6,fc=TEAL,alpha=0.25,ec="none"))
a.annotate("Músculo temporal\n(zona azul)",(7.1,7.6),(7.4,9.3),fontsize=8.5,arrowprops=dict(arrowstyle="-",color="#555"))
# back of head and shoulders
a=axs[1]; a.set_title("Nuca y hombros (de espaldas)",color=NAVY,fontsize=11)
a.add_patch(Ellipse((5,6.6),4.6,5.4,fc=SKIN,ec=EDGE,lw=2))
a.add_patch(Rectangle((4.0,2.6),2.0,1.6,fc=SKIN,ec=EDGE,lw=2))
a.add_patch(Polygon([[0.6,1.0],[4.0,2.6],[6.0,2.6],[9.4,1.0],[9.4,0.3],[0.6,0.3]],fc=SKIN,ec=EDGE,lw=2))
for x in (4.2,5.8): a.add_patch(Circle((x,4.35),0.22,fc=RED,ec="white",lw=1.2))
for x in (2.4,7.6): a.add_patch(Circle((x,1.75),0.22,fc=ORANGE,ec="white",lw=1.2))
a.add_patch(Rectangle((3.9,4.05),2.2,0.6,fc=TEAL,alpha=0.25,ec="none"))
a.annotate("GB20 (Fengchi): huecos bajo\nla base del cráneo, a ambos\nlados de la columna",(4.2,4.35),(0.0,9.0),fontsize=8.5,arrowprops=dict(arrowstyle="-",color="#555"))
a.annotate("Zona suboccipital (azul):\nliberación con pelotas",(5.8,4.35),(5.6,9.0),fontsize=8.5,arrowprops=dict(arrowstyle="-",color="#555"))
a.annotate("GB21 (Jianjing): parte alta\ndel trapecio. NO en embarazo",(7.6,1.75),(4.6,-0.4),fontsize=8.5,color=ORANGE,arrowprops=dict(arrowstyle="-",color=ORANGE))
# hand and forearm
a=axs[2]; a.set_title("Mano y antebrazo",color=NAVY,fontsize=11)
# dorsal hand simplified
a.add_patch(FancyBboxPatch((1.0,4.6),3.0,3.0,boxstyle="round,pad=0.1,rounding_size=0.6",fc=SKIN,ec=EDGE,lw=2))
for i,x in enumerate([1.2,1.9,2.6,3.3]): a.add_patch(FancyBboxPatch((x,7.6),0.55,1.8-0.15*abs(i-1.5),boxstyle="round,pad=0.05,rounding_size=0.25",fc=SKIN,ec=EDGE,lw=1.5))
a.add_patch(Polygon([[1.0,5.6],[0.1,6.9],[0.35,7.3],[1.2,6.5]],fc=SKIN,ec=EDGE,lw=1.5))
a.add_patch(Rectangle((1.4,2.2),2.2,2.4,fc=SKIN,ec=EDGE,lw=2))
a.add_patch(Circle((1.25,6.05),0.22,fc=RED,ec="white",lw=1.2))
a.annotate("LI4 (Hegu): dorso de la mano,\nentre pulgar e índice.\nNO en embarazo",(1.25,6.05),(0.0,0.5),fontsize=8.5,arrowprops=dict(arrowstyle="-",color="#555"))
# forearm palmar
a.add_patch(Rectangle((6.0,1.5),2.0,5.5,fc=SKIN,ec=EDGE,lw=2))
a.add_patch(FancyBboxPatch((5.8,7.0),2.4,2.2,boxstyle="round,pad=0.1,rounding_size=0.6",fc=SKIN,ec=EDGE,lw=2))
a.plot([6.0,8.0],[7.0,7.0],color=EDGE,lw=1.5,ls="--")
a.plot([6.75,6.75],[2.0,7.0],color="#c9b49e",lw=1.2); a.plot([7.25,7.25],[2.0,7.0],color="#c9b49e",lw=1.2)
a.add_patch(Circle((7.0,5.4),0.22,fc=RED,ec="white",lw=1.2))
a.annotate("PC6 (Neiguan): cara interna,\n3 dedos por encima del pliegue\nde la muñeca, entre los dos\ntendones. Útil para la náusea",(7.0,5.4),(4.6,0.2),fontsize=8.5,arrowprops=dict(arrowstyle="-",color="#555"))
a.text(8.15,6.6,"pliegue de\nla muñeca",fontsize=7,color="#777")
fig.text(0.01,0.01,"Esquema orientativo. Rojo: puntos de acupresión estudiados en ensayos pequeños (evidencia limitada; la más sólida es PC6 para la náusea). Azul: zonas musculares para automasaje. Naranja: evitar en el embarazo.",fontsize=7.5,color="#555")
plt.tight_layout(rect=(0,0.04,1,1)); plt.savefig(out+"fig_acupresion.png"); plt.close()

# 2. Flowchart first 60 minutes
fig,ax=plt.subplots(figsize=(11,7),dpi=200); ax.set_xlim(0,11); ax.set_ylim(0,7); ax.axis("off")
def box(x,y,w,h,t,c,fs=9,tc="white"):
    ax.add_patch(FancyBboxPatch((x,y),w,h,boxstyle="round,pad=0.04,rounding_size=0.12",fc=c,ec="none")); ax.text(x+w/2,y+h/2,t,ha="center",va="center",fontsize=fs,color=tc)
def arr(x1,y1,x2,y2): ax.add_patch(FancyArrowPatch((x1,y1),(x2,y2),arrowstyle="-|>",mutation_scale=13,color="#444",lw=1.3))
ax.text(0.1,6.65,"Cuando empieza un ataque: qué hacer en los primeros minutos y a las 2 horas",fontsize=12.5,color=NAVY,fontweight="bold")
box(0.2,5.3,3.0,0.9,"¿Señal de alarma?\n(cap. 18: dolor en trueno, fiebre,\ndéficit nuevo, aura > 1 h...)",RED,8.5)
box(0.2,3.9,3.0,0.8,"SÍ → urgencias / 112",RED,10)
arr(1.7,5.3,1.7,4.72)
box(3.8,5.3,3.0,0.9,"NO → MINUTO 0\nMedicación del plan,\ncon el dolor aún leve",NAVY,9)
arr(3.2,5.75,3.8,5.75)
box(7.4,5.3,3.4,0.9,"¿Náuseas o vómitos?\nForma nasal, bucodispersable\no antiemético antes",TEAL,8.5)
arr(6.8,5.75,7.4,5.75)
box(3.8,3.7,3.0,1.1,"MINUTOS 1-15\nLugar oscuro y silencioso\nFrío en frente, sienes o cuello\nAgua a sorbos",GREEN,8.5)
arr(5.3,5.3,5.3,4.82)
box(7.4,3.7,3.4,1.1,"MINUTOS 15-45\nRespiración lenta (4-6)\nDispositivo si lo tienes\nAcupresión PC6 si hay náusea\nIntentar dormir",GREEN,8.5)
arr(6.8,4.25,7.4,4.25)
box(3.8,1.9,3.0,1.1,"MINUTO 120\n¿Sin dolor o leve?\n→ seguir con lo habitual",GRAY,8.8)
box(7.4,1.9,3.4,1.1,"MINUTO 120\n¿Sigue moderado o intenso?\n→ 2.ª opción del plan\n(combinación o rescate)",ORANGE,8.5)
arr(9.1,3.7,9.1,3.02); arr(8.0,3.7,5.6,3.02)
box(3.8,0.3,7.0,0.9,"Anota en el diario: hora, fármaco, dosis y respuesta a las 2 h.\nSi el ataque supera las 72 h o necesitas rescate a menudo, consulta.",NAVY,8.8)
arr(5.3,1.9,5.3,1.22); arr(9.1,1.9,9.1,1.22)
ax.text(0.2,2.6,"Las medidas caseras\nacompañan a la medicación,\nno la sustituyen\nen un ataque moderado\no intenso.",fontsize=9,color="#333")
plt.savefig(out+"fig_primeros60.png",bbox_inches="tight"); plt.close()

# 3. Magnesium forms elemental content
forms=[("Óxido",60),("Carbonato",28),("Citrato (trimagnésico)",16),("Malato",15),("Bisglicinato / glicinato",14),("Cloruro",12),("Lactato",12),("Pidolato",9)]
fig,ax=plt.subplots(figsize=(9,4.8),dpi=200)
y=range(len(forms))[::-1]
ax.barh(list(y),[f[1] for f in forms],color=[GRAY if f[0]=="Óxido" else TEAL for f in forms])
for yi,(n,v) in zip(y,forms): ax.text(v+1,yi,f"≈{v} %  →  {round(400/(v/100)/50)*50:,} mg de sal para 400 mg de Mg".replace(",","."),va="center",fontsize=8.5)
ax.set_yticks(list(y)); ax.set_yticklabels([f[0] for f in forms],fontsize=9); ax.set_xlim(0,115)
ax.spines[["top","right"]].set_visible(False); ax.set_xlabel("Magnesio elemental en la sal (%, aproximado)")
ax.set_title("No es lo mismo «500 mg de citrato de magnesio» que «500 mg de magnesio»",fontsize=11,color=NAVY,loc="left")
fig.text(0.01,0.01,"El óxido contiene mucho magnesio, pero se absorbe peor y da más diarrea. Las sales orgánicas (citrato, bisglicinato) se absorben mejor. \nValores aproximados; comprueba siempre en la etiqueta el «magnesio elemental» o el % del VRN (375 mg).",fontsize=7,color="#555")
plt.tight_layout(rect=(0,0.08,1,1)); plt.savefig(out+"fig_magnesio.png"); plt.close()
print("ok")
