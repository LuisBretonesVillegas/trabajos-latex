# Criterios de los apuntes de Medicina

Requisitos que deben cumplir **todos** los apuntes de esta carpeta. Igual que
en las prácticas: no son orientativos, cada punto se cumple o el tema no está
terminado. Prioridad sobre `CLAUDE.md` (de esta carpeta y de la raíz).

Al acabar cada tema, repasar esta lista y entregar la checklist con
`[x]` cumplido — dónde / `[ ]` no cumplido — qué falta.

## Datos de la estudiante (POR RELLENAR — preguntar a Luis)

- Universidad y curso: `FALTA`
- Asignaturas: `FALTA`
- Tipo de examen de cada asignatura (test / desarrollo / casos clínicos /
  prácticas / ECOE): `FALTA`
- Formato en que estudia (impreso / tablet / pantalla) — condiciona márgenes,
  colores y tamaño de letra: `FALTA`
- Preferencias suyas (resúmenes cortos o desarrollados, colores, mnemotecnias
  sí/no, preguntas tipo test sí/no): `FALTA`

Mientras esto esté sin rellenar, **preguntar** antes de decidir sobre esos
puntos; no asumir.

## Contenido y rigor

- [ ] Todo el contenido sale de la **fuente indicada** (temario, diapositivas,
      libro del profesor); la fuente se cita al principio del tema.
- [ ] **Cubre todos los epígrafes del temario** del tema, en el orden del
      profesor. Nada del temario se queda fuera; lo que no esté en el temario
      se marca como «Ampliación» o se omite.
- [ ] Ningún dato inventado: dosis, valores de referencia, cifras,
      clasificaciones y criterios diagnósticos coinciden con la fuente.
- [ ] Lo dudoso o no contrastado está marcado con `\todo{VERIFICAR: ...}`.
- [ ] Discrepancias fuente ↔ guías actuales señaladas en nota (gana la fuente).
- [ ] Fármacos por DCI.
- [ ] Siglas y abreviaturas definidas en su primer uso y en la lista de
      abreviaturas.
- [ ] Epónimos correctos (signo de Murphy, tríada de Virchow...) y explicados.

## Estructura de cada tema

- [ ] Objetivos / qué entra, al principio.
- [ ] Enfermedades con el esquema: definición · epidemiología · etiología ·
      fisiopatología · clínica · diagnóstico · diagnóstico diferencial ·
      tratamiento · pronóstico (los apartados que la fuente trate).
- [ ] Al menos una **tabla comparativa** cuando haya entidades que se confunden
      entre sí.
- [ ] **Algoritmo o esquema** para cada proceso diagnóstico o terapéutico
      que la fuente presente paso a paso.
- [ ] Caja de **Puntos clave** al final (≤ ½ página).
- [ ] **Preguntas de autoevaluación** (mínimo 5 por tema) con solución
      razonada en el anexo de soluciones. Formato adaptado al tipo de examen.
- [ ] Lo que el profesor ha remarcado como «cae en el examen» va en caja
      **Ojo examen**.

## Formato

- [ ] Índice al principio del documento; cada tema empieza en página nueva.
- [ ] Portada con asignatura, curso académico y tema(s).
- [ ] Unidades y dosis con `siunitx`, coma decimal.
- [ ] Tablas con `booktabs`, sin líneas verticales.
- [ ] Figuras rotuladas en español, con pie descriptivo y **atribución** de
      la fuente/licencia si no son propias.
- [ ] Ninguna imagen de paciente identificable.
- [ ] Referencias cruzadas con `\cref`, sin `??`.

## Compilación

- [ ] Compila limpio (sin errores, sin referencias rotas, sin overfull > 20pt).
- [ ] Lista final de `\todo{VERIFICAR}` / `\todo{FALTA}` pendientes entregada
      en el último mensaje.

---

## Criterios por asignatura

Cada asignatura añade aquí su apartado con lo que salga de su guía docente o
temario: temas que entran, tipo de examen, lo que el profesor exige o
remarca, y las decisiones tomadas (con fecha), como en `../fisica/CRITERIOS.md`.

<!-- Plantilla:
## <Asignatura> (<curso>)

Fuente: <temario / libro / diapositivas>. Documento: `<asignatura>.tex`.
Examen: <tipo, fecha>.

- [ ] Tema 1 — <nombre>
- [ ] Tema 2 — <nombre>

### Decisiones tomadas (<fecha>)

- ...
-->
