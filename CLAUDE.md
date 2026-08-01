# Trabajos LaTeX — Universidad

Documentos académicos en español: prácticas, memorias e informes del Grado en
Ingeniería Informática (UAL).

## Entorno

Windows + MiKTeX + Strawberry Perl. El proyecto vive en `C:\dev\latex\trabajos-latex`.
MiKTeX instala los paquetes que falten automáticamente al compilar.

## Cómo compilar

Desde la raíz del proyecto:

```
latexmk -pdf -synctex=1 -interaction=nonstopmode -file-line-error -outdir=build main.tex
```

El PDF sale en `build/main.pdf`. Añade `-shell-escape` solo si el documento usa
minted o TikZ con `externalize`.

## Ciclo de trabajo obligatorio

1. Haz el cambio en el `.tex`.
2. Compila con el comando de arriba.
3. Si hay errores, **lee `build/main.log`**. Busca las líneas que empiezan por `!`
   y las de formato `fichero.tex:LÍNEA: mensaje`. No pidas capturas de pantalla:
   el log tiene toda la información que necesitas.
4. Arregla y vuelve a compilar. Repite hasta que compile limpio.
5. Al terminar, resume en 2-3 líneas qué cambiaste y si quedan warnings relevantes
   (referencias sin resolver, citas rotas, overfull hbox > 20pt).

Ignora los `Underfull \vbox` y los overfull pequeños salvo que se pidan.

## Errores frecuentes

- **`Undefined control sequence`** → falta un paquete o hay una errata en el comando.
  Añade el paquete; no inventes comandos.
- **`File 'X.sty' not found`** → MiKTeX debería instalarlo solo. Si no, avisa antes
  de ejecutar `miktex packages install X`.
- **Referencias `??`** → hacen falta dos pasadas; `latexmk` ya lo gestiona. Si persiste,
  la etiqueta no existe o está mal escrita.
- **Errores de biber** → la bibliografía está comentada por defecto. Si la activas,
  descomenta a la vez `\usepackage{biblatex}`, `\addbibresource` y `\printbibliography`,
  y crea `referencias.bib`.
- **Ficheros bloqueados al compilar** → hay otro `pdflatex` corriendo. No lances
  compilaciones en paralelo.

## Convenciones

- Idioma: **español** (`babel`). Comillas latinas «».
- Unidades: **siempre `siunitx`** (`\qty{10}{\kilo\watt}`), nunca a pelo.
  Números sueltos con `\num{}`. Separador decimal: coma.
- Etiquetas: `sec:`, `fig:`, `tab:`, `eq:`, `lst:`, `anx:`. Referencias con `\cref`.
- Tablas: `booktabs`, sin líneas verticales. Columnas numéricas con `S[table-format=...]`,
  ajustando el formato al número más largo de la columna.
- Código: entorno `lstlisting` o `\lstinputlisting` desde `codigo/`. Indica siempre
  el `language=`.
- Figuras: en `figuras/`, vectoriales (PDF/SVG) cuando sea posible.
- Secciones largas: fichero propio en `secciones/`, incluido con `\input`.
- Codificación de todos los `.tex`: **UTF-8 sin BOM**.
## Criterios de evaluación del profesor — NO NEGOCIABLE

Algunas prácticas llevan criterios de evaluación o requisitos de formato
impuestos por el profesor (en el enunciado, en una rúbrica, o en un archivo
que dejo en el proyecto).

### Detección obligatoria al empezar

Antes de escribir o modificar cualquier práctica:

1. Busca en la raíz del proyecto un archivo `CRITERIOS.md` (o `criterios.md`,
   `rubrica.md`, `RUBRICA.md`). Si existe, léelo ENTERO antes de tocar nada.
2. Si te paso un PDF o texto de enunciado, extrae de él todo requisito de
   formato o evaluación: apartados obligatorios, orden de secciones, límites
   de páginas, elementos exigidos (portada, índice, capturas, tablas de
   verdad, código comentado, bibliografía, reflexión personal...), formato
   de entrega y cualquier criterio con el que se puntúe.
3. Si extraes criterios de un enunciado y no existe `CRITERIOS.md`, créalo tú
   con la lista de requisitos como checklist, y dime que lo has creado.
4. Si NO hay criterios por ningún lado, dímelo explícitamente y aplica solo
   las convenciones generales de este documento.

### Cumplimiento

- Los criterios del profesor tienen PRIORIDAD ABSOLUTA sobre las convenciones
  de este CLAUDE.md y sobre cualquier preferencia de estilo. Si un criterio
  contradice una convención mía, gana el criterio, y me avisas del conflicto.
- Los criterios NO son orientativos. Cada requisito se cumple o el trabajo
  está mal. No hay interpretación laxa: "se recomienda incluir X" en un
  enunciado de práctica se trata como obligatorio.
- Si un criterio es ambiguo (p. ej. "extensión razonable"), NO decidas tú:
  pregúntame antes de asumir una interpretación.

### Verificación obligatoria antes de dar nada por terminado

Al acabar cualquier tarea sobre una práctica con criterios:

1. Repasa `CRITERIOS.md` punto por punto contra el documento actual.
2. Genera una checklist de verificación con este formato:
   - [x] Criterio cumplido — dónde (sección/página)
   - [ ] Criterio NO cumplido — qué falta
3. Si algún criterio no se cumple, CORRÍGELO ANTES de reportar. No me
   entregues el resumen con criterios pendientes salvo que corregirlo
   requiera información que solo yo tengo (p. ej. capturas del simulador,
   número de grupo, decisiones de diseño). En ese caso, dime exactamente
   qué necesitas de mí y deja el hueco marcado con un comando visible:
   \todo{FALTA: descripción} (define \newcommand{\todo}[1]{\textcolor{red}{\textbf{[#1]}}}
   en el preámbulo si no existe).
4. La checklist final se incluye SIEMPRE en tu último mensaje. Sin checklist,
   la tarea no está terminada.

### Regla de compilación final

Un documento que cumple todos los criterios pero no compila, o compila con
referencias rotas (??), NO está terminado. La verificación incluye una
compilación limpia final.

## Reglas

- **No reformatees partes del documento que no se han pedido.** Cambios quirúrgicos.
- **No toques `build/`.** Es salida generada.
- Si una decisión es ambigua (estructura, formato, redacción), pregunta antes de elegir.
- Avisa antes de instalar paquetes o cambiar el preámbulo de forma sustancial.
- No hagas `git commit` ni `git push` salvo que se pida explícitamente.
