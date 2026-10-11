# Sistemas Operativos

Prácticas y memorias de la asignatura **Sistemas Operativos**.

- **Plantilla base:** `../plantilla/`. Es la plantilla maestra: no se trabaja
  allí. Para una práctica nueva, copia su contenido aquí y renombra el `.tex`.
- **Criterios del profesor:** irán en `CRITERIOS.md` dentro de esta carpeta
  cuando exista. Si está, léelo entero antes de tocar nada: tiene prioridad
  absoluta sobre cualquier convención de estilo.
- **Reglas generales** (compilación, convenciones, ciclo de trabajo): en el
  `CLAUDE.md` de la raíz del repositorio.

## Compilar

Desde esta carpeta:

```
latexmk -pdf -synctex=1 -interaction=nonstopmode -file-line-error -outdir=build practica1.tex
```
