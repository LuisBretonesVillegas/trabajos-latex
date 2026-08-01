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

## Reglas

- **No reformatees partes del documento que no se han pedido.** Cambios quirúrgicos.
- **No toques `build/`.** Es salida generada.
- Si una decisión es ambigua (estructura, formato, redacción), pregunta antes de elegir.
- Avisa antes de instalar paquetes o cambiar el preámbulo de forma sustancial.
- No hagas `git commit` ni `git push` salvo que se pida explícitamente.
