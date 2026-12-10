# Migraña · Guía de referencia (web)

Versión web de la guía «Migraña: del gen a la sinapsis, del síntoma al tratamiento» (edición 2026), publicada como utilidad gratuita de SMASP.

- Web: `https://migrana.smasp.org/`
- Tecnología: PHP 8.2+ sin base de datos, desplegado en Hostinger desde este repositorio (igual que SMASP Call).
- Sin cookies ni seguimiento.

## Qué incluye

- **62 capítulos** en siete partes, más páginas de presentación, epílogo y anexos.
- **Buscador** (`/buscar?q=...`) insensible a acentos.
- **Asistente** (`/asistente`): responde solo con fragmentos del libro, cita el capítulo y avisa ante señales de alarma. Usa una API compatible con OpenAI (la misma configuración que SMASP Call).
- **Versión completa** para imprimir o guardar en PDF (`/completo`) y **descarga en Word** (`descargas/`).
- Enlaces automáticos entre capítulos («capítulo 41» → enlace), distintivos de evidencia (A-D) y de veredicto (CHISME, Dudoso…).
- Diseño adaptable a móvil, modo oscuro automático, estilos de impresión y `sitemap.xml`.

## Cómo actualizar el contenido

Todo el texto está en **`content/`**, un archivo Markdown por capítulo. Es la **fuente única**: de ahí sale la web y también el Word.

1. Abre el archivo del capítulo en GitHub (por ejemplo, `content/510-c43-remedios-caseros-para-el-ataque.md`).
2. Pulsa el lápiz («Edit»), cambia el texto y guarda con «Commit changes».
3. Hostinger publica el cambio automáticamente.
4. Actualiza la fecha de la primera línea del archivo: `<!-- revisado: AAAA-MM-DD -->` (se muestra como «Última revisión»).

### Formato de los archivos

- Nombre: `NNN-tipo-titulo.md`. `NNN` marca el orden (de 10 en 10, para poder intercalar). `tipo` es `cNN` (capítulo número NN), `parte` (portada de una parte) o `extra` (página sin número).
- Cada archivo empieza con un único título de nivel 1 (`# Título`). Los apartados usan `##` y se numeran solos en la web (41.1, 41.2…).
- Recuadros:

  ```
  ::: {custom-style="Recuadro Clave"}
  **Idea clave.** Texto...
  :::
  ```

  Estilos disponibles: `Recuadro Clave` (azul), `Recuadro Ciencia` (morado), `Recuadro Practico` (verde), `Recuadro Alerta` (naranja) y `Recuadro Chisme` (rojo).
- Grado de evidencia: escribe `**Evidencia: B.**` y la web lo muestra como distintivo. Veredictos: `**CHISME**`, `**Dudoso**`.
- Figuras: `![Pie de figura.](img/nombre.png){width=15cm}`. Sube la imagen a `img/` y, si quieres que cargue más rápido, una copia `.webp` con el mismo nombre.
- Para añadir un capítulo nuevo: crea el archivo con el número de orden y de capítulo adecuados y renumera los siguientes si hace falta (las referencias «capítulo N» del texto deben revisarse a mano).

### Regenerar el Word

Con [pandoc](https://pandoc.org) instalado, desde la raíz del repositorio:

```
bash tools/construir_libro.sh
```

Genera `descargas/Migrana_Guia_de_Referencia_2026.docx` con los estilos de `tools/ref.docx`. Las figuras de datos se generan con los scripts `tools/figs*.py` (Python + matplotlib).

## Puesta en marcha en Hostinger

1. **Subdominio:** crea `migrana.smasp.org` en Hostinger.
2. **Git:** en «Avanzado → Git», enlaza este repositorio (rama `main`) con la carpeta del subdominio y activa el despliegue automático (como en SMASP Call).
3. **PHP:** versión 8.2 o superior con las extensiones `curl`, `mbstring` y `dom` (vienen activadas por defecto).
4. **Configuración del asistente** (opcional; sin ella la web funciona y el asistente queda desactivado):
   - Copia `config.sample.php` como `config.php` en una carpeta **fuera de la pública**, junto a la del subdominio: `../migrana_private/config.php`.
   - Rellena `ai_url`, `ai_key` y `ai_model` con los mismos valores que SMASP Call (Ajustes → Asistente de IA).
   - Ajusta los límites de uso (`limite_hora`, `limite_dia`, `limite_global_dia`) para controlar el gasto.
   - Si no puedes crear la carpeta fuera, deja `config.php` en la raíz: `.htaccess` impide descargarlo. Nunca lo subas al repositorio (está en `.gitignore`).

## Estructura

```
index.php           páginas (portada, capítulos, índice, buscador, asistente, versión completa, sitemap)
asistente.php       API del asistente (POST JSON)
app/lib.php         contenidos, Markdown → HTML, búsqueda y recuperación de fragmentos
app/layout.php      plantilla común
app/vendor/         Parsedown y ParsedownExtra (licencia MIT)
assets/             CSS, JS, icono
content/            el libro, un archivo por capítulo (fuente única)
img/                figuras (PNG/JPG + WebP)
descargas/          libro en Word
tools/              script para regenerar el Word, estilos y scripts de figuras
```

## Privacidad y avisos

- No hay cookies, analítica ni registro de las preguntas. Para los límites de uso se guarda solo un identificador anónimo y diario (hash) por dirección IP, que se borra a los tres días.
- Las preguntas del asistente se envían al proveedor de IA configurado para generar la respuesta; la página lo indica a los usuarios.
- Todas las páginas muestran el aviso de que la guía no sustituye la atención médica.
