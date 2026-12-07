# Criterios del profesor — Prácticas de Laboratorio de Física

Fuentes: «Teoría de la medida. Guía para la realización de prácticas»
(J. A. Romero Ramos), `Plantilla_Informe` (Word del Aula Virtual) y el guion
de cada práctica. Valen para **todas** las prácticas de física; al final hay
un apartado específico por práctica.

## Estructura del informe (orden obligatorio)

- [ ] **Portada** con: título de la práctica, autores, fecha de realización,
      fecha de entrega y código de seguimiento `GTAXPY`
      (X = n.º de grupo de trabajo, Y = n.º de pareja).
- [ ] **1. Resumen extendido**: objetivos, fundamentos teóricos y ecuaciones,
      materiales e instrumentos **con sus características y sensibilidades**,
      metodología experimental, procedimientos de medida y expresiones
      matemáticas para el tratamiento de datos. **Máximo 1 cara.**
- [ ] **2. Tratamiento de datos y resultados**: cálculos, estimación de
      incertidumbres, gráficas y ajustes **pedidos en el guion**. **Máximo 2 caras.**
  - [ ] La gráfica va en esta sección junto con sus datos.
  - [ ] Tabla de la regresión `y = a·x + b` con: pendiente (a), error de la
        pendiente (Δa), ordenada (b), error de la ordenada (Δb) y R².
  - [ ] Donde se requiera: comparación analítica de la ecuación teórica
        `F = F(x, y, z)` con la experimental `y = a x + b`.
  - [ ] Derivadas parciales desarrolladas (expresión analítica) allí donde
        haya propagación de errores, y luego evaluadas.
  - [ ] Valor final expresado como `x ± Δx` con unidades.
- [ ] **3. Análisis y conclusiones**: respuesta razonada a las cuestiones del
      guion, interpretación, comparación con valores teóricos o de referencia
      (**error absoluto y relativo**), fuentes de incertidumbre. **Máximo 2 caras.**
- [ ] **4. Hoja de toma de datos**: la hoja original, tomada a mano,
      **firmada/sellada por el profesor**.
- [ ] Extensión total: unas 3 hojas + la hoja de datos (como mucho 1 hoja extra).
- [ ] Bien redactado y estructurado según la plantilla del Aula Virtual
      (se replica su aspecto: cabecera con logo, portada con tablas, pie «pág. N»).
- [ ] Entrega **impresa**, en la sesión de grupo de trabajo, **1 semana** después
      de la toma de datos.
- [ ] Solo figuran como autores quienes asistieron a la sesión de laboratorio.

## Expresión de resultados

- [ ] Toda medida como `X ± ΔX unidades`.
- [ ] El error con **una sola cifra significativa**, bien redondeado
      (≥ 5 redondea hacia arriba).
- [ ] La magnitud redondeada **en la misma posición decimal** que el error.
- [ ] Siempre con unidades.

## Incertidumbres

- [ ] Medida directa única: Δ = sensibilidad del instrumento.
- [ ] N medidas: valor medio y error estándar `ΔX = S/√N`
      (salvo que el guion pida otra cosa; ver decisiones abajo).
- [ ] Medida indirecta: `ΔF = Σ |∂F/∂xi| · Δxi`.
- [ ] Incertidumbre relativa `ΔX/X` (en %) de los resultados finales (guía,
      «Tipos de incertidumbre» y paso 7 del ejemplo de medida indirecta).
- [ ] Error absoluto `EA = |x_exp − x_real|` y relativo `ER = EA/x_real · 100 %`.
- [ ] Fuentes de incertidumbre clasificadas como **sistemáticas** o
      **accidentales** (guía, «Tipos de error»).
- [ ] Clasificación: |ER| < 1 % muy exacta; 1 % ≤ |ER| < 3 % aceptable;
      |ER| ≥ 3 % no aceptable.

## Gráficas

- [ ] Título claro y representativo.
- [ ] Variable independiente en X, dependiente en Y.
- [ ] Cada eje con magnitud y unidades.
- [ ] Escalas uniformes y adecuadas al rango de datos.
- [ ] Puntos experimentales con símbolos visibles, **sin unir**.
- [ ] Barras de error horizontales y verticales cuando corresponda.
- [ ] Recta/curva de ajuste (regresión), con su ecuación y R²; nunca unir los
      puntos con una poligonal.

---

## P7 — Parámetros de un generador real de voltaje

Documento: `P7-generador.tex`. Datos en `datos/`, cálculos con
`codigo/p7_calculos.py`.

- [ ] Medir V0 en circuito abierto, con su error (Método 1).
- [ ] 10 parejas (I en mA, V en V) recorriendo el mayor rango posible, con ΔI y ΔV.
- [ ] Método 1: tabla ampliada `i | I | V | V0 − V | ri | Ri`, con unidades;
      `ri = (V0 − V)/I`, `Ri = V/I`.
- [ ] Método 1: r = media de los ri; error de r = **varianza** de los datos.
- [ ] Método 1: resultado `V0 = … ; r = …` con errores y unidades.
- [ ] Método 2: gráfica V frente a I (curva característica).
- [ ] Método 2: ajuste por mínimos cuadrados con pendiente, ordenada y sus errores.
- [ ] Método 2: resultado `V0 = … ; r = …` con errores y unidades.
- [ ] Potencia: tabla `I | V | Ri | Ri/ri | Pi`, con `P = I²R`.
- [ ] Potencia: gráfica P frente a R/r y comprobación del máximo en R/r = 1.
- [ ] Cuestión 1: comparar V0 y r de los dos métodos y comentar.
- [ ] Cuestión 2: demostrar `Vab = V0/(1 + r/Rv)` y calcular Rv del voltímetro.
- [ ] Cuestión 3: corriente de cortocircuito (corte con el eje I), valor y significado.
- [ ] Cuestión 4: justificar que se verifica el teorema de máxima transferencia
      de potencia.

### Decisiones tomadas (consultadas con Luis, 11/11/2026)

- **Error de r (Método 1)**: se usa la **varianza muestral literal**
  `S² = Σ(ri − r̄)²/(N − 1)`, como pide el guion, aunque la guía general dice
  `S/√N` (y la varianza sale en Ω²). En el informe se indica en una nota.
- **Aspecto**: se replica la plantilla Word del profesor (prevalece sobre la
  plantilla LaTeX propia y sobre la convención de tablas sin líneas verticales
  en la portada y en la tabla de regresión).
- **Gráficas y regresión (cambiado el 11/11/2026 a petición de Luis)**: en
  **Microsoft Excel siguiendo el Tutorial_Excel** del Aula Virtual. Las
  automatiza `codigo/p7_excel.ps1` (lo llama `p7_calculos.py`): dispersión
  solo con marcadores, línea de tendencia lineal con ecuación y R², título y
  ejes con unidades, barras de error y `ESTIMACION.LINEAL` para Δa y Δb. El
  script comprueba que ESTIMACION.LINEAL coincide con su propio cálculo. Las
  gráficas se exportan a PNG al triple de tamaño (no pasan por la impresora).
- **Eje R/r de la gráfica de potencia lineal**, no logarítmico: la guía pide
  «escalas uniformes».

---

## P13 — Efecto fotoeléctrico. Constante de Planck (Opción A)

Documento: `P13-fotoelectrico.tex`. Datos en `datos/p13-*.csv`, cálculos con
`codigo/p13_calculos.py` (gráficas con `codigo/p13_excel.ps1`).
Sesión: 26/11/2026 → entrega 03/12/2026.

Ensayo 1 (sin diafragma):
- [ ] Tabla `color | λ (nm) | f (10¹⁴ Hz) | V_B (V) | E_B (eV)` para los 5
      filtros (azul 428, verde 460, amarillo 492, naranja 530, rojo 590 nm).
- [ ] Gráfica E_B (eV) frente a la frecuencia del filtro.
- [ ] Ajuste lineal por mínimos cuadrados `E_B = a f + b`.
- [ ] Energía de extracción del material `φ ± Δφ`.
- [ ] Constante de Planck `h ± Δh`.
- [ ] Longitud de onda umbral del material.
- [ ] Cuestión: con los datos anteriores, buscar información sobre el material
      del cátodo.

Ensayo 2 (verificación de la independencia de la intensidad, con un diafragma
en la ranura estrecha):
- [ ] Misma tabla para los 5 filtros.
- [ ] Gráfica E_B frente a f.
- [ ] Ajuste lineal `E_B = a f + b`.
- [ ] `φ ± Δφ` y `h ± Δh`.
- [ ] Cuestión: discutir las discrepancias entre los dos ensayos; ¿son
      comparables desde el punto de vista de los errores?

### Decisiones tomadas (23/11/2026)

- λ se toma **exacta** (la da el guion sin incertidumbre): f sin barra de
  error horizontal; ΔE_B = ΔV_B = sensibilidad del visor.
- E_B en eV = |V_B| en V (el visor marca V_B negativo).
- h se da en J·s (y en eV·s); se compara con el valor exacto del SI
  6,62607015·10⁻³⁴ J·s (error absoluto y relativo).
- λ₀ solo para el ensayo 1 (el guion solo la pide ahí).
- Mismo aspecto y autores que P7. El código de seguimiento queda como
  FALTA hasta que Luis lo dé.
- **Bibliografía de la cuestión 1** (02/12/2026, la pidió el compañero):
  con número volado (paquete `cite`, opción `super`) y sección «Bibliografía»
  debajo de las Conclusiones (lo pidió Luis: la plantilla no trae
  bibliografía). Cs y Ag: Michaelson, *J. Appl.
  Phys.* 48, 4729 (1977). Ag–O–Cs: Hamamatsu, *Photomultiplier Tubes: Basics
  and Applications*, 4.ª ed., 2017, pp. 33 y 37 (400–1200 nm, comprobado en
  el PDF). Por eso λ₀ ≈ 1200 nm y φ ≈ 1,0 eV (antes ponía 1100 nm/1,1 eV, de
  memoria).

## P2 — Líneas equipotenciales en un cable coaxial

Documento: `P2-coaxial.tex`. Datos en `datos/p2-*.csv`, cálculos con
`codigo/p2_calculos.py` (gráficas con `codigo/p2_excel.ps1`).
Sesión: 03/12/2026 → entrega 17/12/2026 (fecha que dio Luis el 07/12/2026).

Toma de datos (guion, apartado 5):
- [ ] Aro a potencial cero; equipotenciales de 3, 4, 5, 6, 8, 10 y 12 V.
- [ ] Potencial de cada electrodo, medido pinchando con la sonda.
- [ ] Potencial en varios puntos exteriores al aro.
- [ ] Posición exacta de los electrodos dibujada en el papel de plantilla.

Procesado (guion, apartado 6):
- [ ] Parte 1: representar las equipotenciales sobre el papel de plantilla,
      trazando la línea que se ajusta a los puntos y **etiquetándola con su valor**.
- [ ] Parte 2: V frente a r (distancia radial al electrodo central); observar
      que **no** es lineal.
- [ ] Parte 2: V frente a log r con ajuste por mínimos cuadrados
      `V(r) = A + B log r`; verificar que es lineal.
- [ ] Campo eléctrico en **dos puntos interiores** del cable.
- [ ] Campo eléctrico en **un punto exterior** al aro.
- [ ] Bibliografía: comprobar que la relación teórica V–r del coaxial es
      logarítmica, **citando título, autor, edición y página**.

### Decisiones tomadas (01/12/2026)

- **Logaritmo neperiano** (`ln r`, r en cm). El guion pone «log r» sin base y
  la guía «Teoría de la medida» no la fija; el único logaritmo de los
  documentos del profesor es el neperiano del Tutorial_Excel (ejemplo de
  conductividad, `ln σ = a·(1/T) + b`), y la línea de tendencia
  «Logarítmica» de Excel también usa ln. Así `B = a` sin factores.
- **Campo eléctrico**, según el propio guion (la guía no dice nada): puntos
  interiores con el **método a** (`E = |V1 − V2|/d`, entre dos equipotenciales
  vecinas), comparado con `−dV/dr` del ajuste y con la teoría; punto exterior
  con el **método c** (`E = ΔV_max/Δr` con dos puntas), porque el guion lo
  indica para puntos no próximos a equipotenciales trazadas y fuera del aro
  no hay ninguna. **Requiere medirlo en el laboratorio.**
- **Parte 1**: el papel dibujado a mano se grapa con la hoja de datos y,
  además, el informe incluye la gráfica de los puntos en Excel (pedido por
  Luis).
- **r de cada equipotencial**: media de las distancias de sus puntos al centro
  del hilo, con `Δr = S/√N` (guía, N medidas); si sale menor que la
  sensibilidad de la plantilla, se toma la sensibilidad (se marca con * en
  la tabla).
- **Valor de referencia**: B teórica `−(V_h − V_R)/ln(R/a)` con los radios y
  potenciales medidos de los electrodos (error absoluto y relativo de B y de
  E interior). Fuera del aro, la referencia es E = 0.
- **Bibliografía**: Tipler y Mosca, *Física para la ciencia y la tecnología*,
  vol. 2, 6.ª ed., Reverté, 2010. **Sin página**: Luis decidió (07/12/2026)
  no ponerla, aunque el guion la pide.

### Decisiones tomadas tras la sesión (03/12/2026)

- **Puntos de las equipotenciales**: no se apuntaron en una tabla. Se leen
  sobre la foto del papel dibujado (`datos/p2-fotos/plantilla-dibujada.jpg`):
  cruce de cada línea con 8 rayos desde el centro (12,5; 10) cm, cada 45°,
  calibrado con la cuadrícula. Lo autorizó Luis.
- **Sensibilidad de las posiciones**: Δx = 0,1 cm (regla), por decisión de
  Luis. Radios: hilo 1,6 cm y aro 9,6 cm. V_h = 13,39 V; aro en COM (V_R = 0).
  Voltímetro Mastech MY64, escala 20 V~ (ΔV = 0,01 V).
- **Campo exterior**: **no se midió con dos puntas** (método c). Se usa el
  **método a entre el aro y el punto exterior**, `E = |V − V_R|/(ρ − R)`
  (lo eligió Luis). Puntos exteriores a 3 cm de cada esquina de la plantilla.

## Tutorial_Excel (gráficas y regresión)

- [ ] Datos en dos columnas contiguas (x, y) con cabecera con magnitud y unidades.
- [ ] Gráfico de **Dispersión (X, Y) solo con marcadores**, sin líneas que unan los puntos.
- [ ] x en el eje horizontal, y en el vertical.
- [ ] Título, título de cada eje.
- [ ] **Línea de tendencia Lineal** con «Presentar ecuación» y «Presentar R cuadrado».
- [ ] Ajuste sin imponer b = 0.
- [ ] Δa y Δb con `ESTIMACION.LINEAL(valores_y; valores_x; VERDADERO; VERDADERO)`.
- [ ] Magnitud física por comparación ecuación teórica ↔ experimental, con
      ΔF = |∂F/∂a|·Δa y resultado bien redondeado con unidades.
- [ ] Analizar el significado físico de a y b y la compatibilidad con el modelo.
- **Hoja de toma de datos**: va al final (apartado 4 de la guía). La plantilla
  dice «en esta posición (página 3)», pero esa página es la 7 de la propia
  plantilla, así que se toma como errata.
