#!/bin/bash
# Regenera el libro en Word a partir de content/*.md (requiere pandoc: https://pandoc.org).
# Uso: desde la raíz del repositorio,  bash tools/construir_libro.sh
set -e
cd "$(dirname "$0")/.."
pandoc content/*.md -f markdown+fenced_divs+pipe_tables \
  -o descargas/Migrana_Guia_de_Referencia_2026.docx \
  --reference-doc=tools/ref.docx --toc --toc-depth=2 --number-sections --resource-path=.
echo "Hecho: descargas/Migrana_Guia_de_Referencia_2026.docx"
