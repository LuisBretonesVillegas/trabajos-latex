# Física

Prácticas y memorias de la asignatura **Física**.

- **Informes de laboratorio:** usan `informe-fisica.sty` (réplica de la
  plantilla Word del profesor) y el orden de `CRITERIOS.md`: portada · Resumen
  (≤ 1 cara) · Tratamiento de datos (≤ 2) · Análisis y conclusiones (≤ 2) ·
  Hoja de toma de datos. Modelo: `P7-generador.tex`. Cálculos con un script en
  `codigo/` que lee `datos/*.csv` y genera `secciones/pN-generado.tex`.
- **Gráficas: en Excel, según el Tutorial_Excel del profesor** (no pgfplots).
  Se automatizan por COM con `codigo/pN_excel.ps1` y se exportan a PNG con
  `Chart.Export`. **No usar `ExportAsFixedFormat`** (exportar a PDF): se cuelga
  con la impresora de red y asusta al usuario. Los `.ps1` van en UTF-8 CON BOM.
- **Plantilla base genérica:** `../plantilla/` (no se usa para los informes de
  laboratorio; solo para otros trabajos de la asignatura).
- **Criterios del profesor:** irán en `CRITERIOS.md` dentro de esta carpeta
  cuando exista. Si está, léelo entero antes de tocar nada: tiene prioridad
  absoluta sobre cualquier convención de estilo.
- **Reglas generales** (compilación, convenciones, ciclo de trabajo): en el
  `CLAUDE.md` de la raíz del repositorio.

## Compilar

Desde esta carpeta:

```
python codigo/p7_calculos.py
latexmk -pdf -synctex=1 -interaction=nonstopmode -file-line-error -outdir=build P7-generador.tex

python codigo/p13_calculos.py
latexmk -pdf -synctex=1 -interaction=nonstopmode -file-line-error -outdir=build P13-fotoelectrico.tex

python codigo/p2_calculos.py
latexmk -pdf -synctex=1 -interaction=nonstopmode -file-line-error -outdir=build P2-coaxial.tex
```
