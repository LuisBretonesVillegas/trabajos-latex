# Trabajos LaTeX — Universidad

## Compilar

    latexmk main.tex                  # usa la config de .latexmkrc
    latexmk -c                        # limpia auxiliares
    latexmk -C                        # limpia auxiliares + PDF

En VS Code: `Ctrl+Alt+B` compila, `Ctrl+Alt+V` abre el PDF.
La compilación automática al guardar está DESACTIVADA a propósito
(dos compilaciones a la vez bloquean los ficheros y fallan).

## Agente IA

    claude

Lee `CLAUDE.md`, donde está el comando de compilación y las convenciones.

## Estructura

    main.tex          Documento principal
    secciones/        Secciones largas, incluidas con \input
    figuras/          Imágenes (PDF/SVG preferentemente)
    codigo/           Fuentes para \lstinputlisting
    build/            Salida (ignorada por git)

## Un trabajo por rama o por carpeta

Opción A — un repo por asignatura, ramas por práctica.
Opción B — este repo como plantilla: copia la carpeta y renombra.

## Avisos

- No metas el proyecto en OneDrive: bloquea ficheros durante la compilación.
- Evita rutas con tildes o espacios.
- Guarda los .tex en UTF-8.
