# Apuntes de Medicina

Apuntes de estudio en LaTeX para una amiga de Luis que estudia el **Grado en
Medicina**. No son entregas evaluadas: son material para estudiar (y repasar
antes de exámenes). La lectora final es ella, no un profesor.

Esta carpeta **sustituye** al contexto de Ingeniería Informática del
`CLAUDE.md` raíz. Del raíz siguen valiendo: entorno, comando de compilación,
ciclo de trabajo (compilar → leer `build/*.log` → arreglar), codificación
UTF-8 sin BOM, «no toques `build/`», cambios quirúrgicos y no hacer commit ni
push salvo que se pida (ver memoria de commits).

## Antes de escribir nada

1. Lee **entero** `CRITERIOS.md` de esta carpeta. Es la lista de requisitos de
   los apuntes y tiene prioridad sobre este fichero y sobre el raíz.
2. Identifica la **fuente** del tema: temario/diapositivas del profesor, guía
   docente, libro de referencia o apuntes de clase que Luis deje en `fuentes/`.
   Los apuntes se hacen **a partir de esa fuente**, no de memoria.
3. Si la fuente incluye objetivos del tema, criterios de examen o el tipo de
   examen (test, desarrollo, casos clínicos, ECOE, prácticas de anatomía),
   añádelos a `CRITERIOS.md` en el apartado de la asignatura y avisa.
4. Si no hay fuente, **dilo** antes de empezar: escribir apuntes de medicina
   solo de memoria no se hace sin permiso explícito.

## Rigor médico — NO NEGOCIABLE

- **No inventes nada.** Ni cifras, ni dosis, ni valores de referencia, ni
  epónimos, ni criterios diagnósticos, ni porcentajes de prevalencia. Si un
  dato no está en la fuente y no estás seguro, márcalo con
  `\todo{VERIFICAR: ...}` en vez de rellenar.
- **Dosis, valores de laboratorio y criterios diagnósticos/clasificaciones**
  (p. ej. criterios de Duke, escala de Glasgow, estadios TNM, clasificación
  NYHA): copiados de la fuente, nunca reconstruidos. Indica de qué fuente salen.
- Si la fuente y una guía clínica actual se contradicen, **gana lo que diga el
  profesor** (es lo que se examina); señala la discrepancia en una nota al
  margen para que ella lo sepa.
- Fármacos por su **DCI** (principio activo: «ibuprofeno», no la marca).
  Si la fuente usa la marca, DCI y marca entre paréntesis.
- Terminología médica en español (RANM / Diccionario de términos médicos).
  Si el profesor usa el término en inglés o una sigla inglesa (p. ej. *ECG*,
  *EPOC*/*COPD*), se respeta y se define la primera vez.
- Nada de consejo clínico dirigido a pacientes reales: son apuntes de estudio.

## Estructura de cada tema

Plantilla de tema en `secciones/tema-XX-nombre.tex` incluida desde el
documento de la asignatura con `\input`. Orden por defecto (lo puede cambiar
`CRITERIOS.md`):

1. **Objetivos / qué entra** (del temario del profesor).
2. **Contenido** siguiendo el esquema clásico cuando aplique a una
   enfermedad: definición · epidemiología · etiología · fisiopatología ·
   clínica · diagnóstico · diagnóstico diferencial · tratamiento · pronóstico ·
   complicaciones. Para anatomía/fisiología/bioquímica, el orden del profesor.
3. **Puntos clave** (resumen de repaso en caja, máx. ~½ página).
4. **Preguntas de autoevaluación** con soluciones al final del documento.

## Estilo y formato

- Idioma español, comillas latinas «», `babel` en español.
- Unidades con `siunitx`, incluidas dosis y analítica:
  `\qty{500}{\milli\gram}`, `\qty{120}{\milli\gram\per\deci\litre}`,
  `\qty{8}{\hour}`. Separador decimal: coma. Las unidades de laboratorio, las
  que use la fuente (en España suelen ser mg/dL; no convertir a mmol/L salvo
  que se pida).
- Pauta posológica legible: dosis · vía · frecuencia · duración
  (`\qty{1}{\gram} i.v. cada \qty{8}{\hour}, 7 días`).
- Cajas con `tcolorbox` para: **Puntos clave**, **Clínica/Recuerda**,
  **Ojo examen** (lo que el profesor ha dicho que cae), **Mnemotecnia**.
  Que sean pocas y con significado: si todo va en caja, nada destaca.
- Comparaciones (p. ej. síndrome nefrítico vs nefrótico) en **tablas
  `booktabs`**, sin líneas verticales. Son lo más útil para estudiar: úsalas.
- Esquemas y algoritmos diagnósticos/terapéuticos con TikZ (diagramas de flujo)
  o `forest` para clasificaciones en árbol.
- Negrita solo para el concepto clave de cada párrafo, no frases enteras.
- Etiquetas: `sec:`, `fig:`, `tab:`, `cuadro:`, `alg:` (algoritmos).
  Referencias con `\cref`.
- Lista de **abreviaturas** al principio del documento (paquete `acro` o
  `glossaries`), y cada sigla definida en su primer uso.

## Figuras e imágenes

- En `figuras/`. Prioridad: esquemas propios (TikZ/SVG) > imágenes de la
  fuente del profesor > imágenes con licencia libre (Wikimedia Commons,
  Servier Medical Art CC BY) **siempre con atribución** en el pie.
- Nunca imágenes de pacientes identificables ni capturas de libros con
  copyright sin indicar la procedencia.
- Las imágenes de anatomía deben llevar las estructuras **rotuladas** en
  español.

## Organización

```
medicina/
  CLAUDE.md          este fichero
  CRITERIOS.md       requisitos de los apuntes (leer siempre)
  fuentes/           material del profesor (PDF, diapositivas) — solo lectura
  <asignatura>.tex   documento principal de cada asignatura
  secciones/         un .tex por tema
  figuras/
  build/             salida generada, no tocar
```

Una asignatura = un documento. No mezclar asignaturas en un mismo `.tex` ni
en un mismo commit.

## Compilar

Desde esta carpeta:

```
latexmk -pdf -synctex=1 -interaction=nonstopmode -file-line-error -outdir=build <asignatura>.tex
```

Si usas TikZ con `externalize`, añade `-shell-escape`. Si activas
`glossaries`, latexmk necesita la regla de `makeglossaries` (avisa antes de
tocar `.latexmkrc`).

## Al terminar

Lo del `CLAUDE.md` raíz (resumen de 2-3 líneas, warnings relevantes) **más**
la checklist de `CRITERIOS.md` punto por punto, y la lista de todos los
`\todo{VERIFICAR: ...}` que hayan quedado para que ella los compruebe.
