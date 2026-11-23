# Tecnologías Web

Prácticas y memorias de la asignatura **Tecnologías Web**.

- **Plantilla base:** `../plantilla/`. Es la plantilla maestra: no se trabaja
  allí. Para una práctica nueva, copia su contenido aquí y renombra el `.tex`.
- **Criterios del profesor:** irán en `CRITERIOS.md` dentro de esta carpeta
  cuando exista. Si está, léelo entero antes de tocar nada: tiene prioridad
  absoluta sobre cualquier convención de estilo.
- **Reglas generales** (compilación, convenciones, ciclo de trabajo): en el
  `CLAUDE.md` de la raíz del repositorio.

## Documentación de la web — OBLIGATORIA

El equipo sabe poco de HTML, CSS y JavaScript. Todo lo que se haga en `web/`
tiene que quedar explicado en `Guia-Equipo.tex` (PDF en `build/Guia-Equipo.pdf`)
para que cualquiera lo entienda al leerlo. Un cambio sin documentar no está
terminado.

En cada tarea que toque `web/` (código, plantillas, estilos, datos) o que tome
una decisión sobre la web:

1. **Registro de cambios** (sección «Registro de cambios»): entrada con la fecha
   de hoy, qué se cambió, por qué y en qué ficheros. Lenguaje llano.
2. **Registro de decisiones** (tabla «Decisiones sobre la web»): si hay una
   decisión nueva (del profesor o del grupo), una fila con fecha, quién, qué y
   por qué. Si la decisión cambia una anterior, se dice.
3. **Explicación**: si el cambio introduce algo nuevo (técnica, fichero, filtro
   de formulario, variable CSS, marco, dependencia, parte del backend), se
   explica en el apartado de la guía que le toque, como para alguien que
   empieza, con un ejemplo del propio código si ayuda.
4. **Comentarios en el código** en español: cabecera en cada fichero nuevo y
   comentario en lo que no sea evidente (el porqué, no el qué).
5. Compilar la guía y comprobar que queda limpia.

Al empezar el backend (PHP + MySQL, por indicación de los profesores del
23/11/2026; sustituye a Node.js + Express), la guía crece con un apartado del
servidor explicado al mismo nivel.

## Compilar

Desde esta carpeta:

```
latexmk -pdf -synctex=1 -interaction=nonstopmode -file-line-error -outdir=build practica1.tex
```
