# P13 — Lo que falta

Informe: `P13-fotoelectrico.tex`. Todo lo que falta sale en rojo como **[FALTA…]** en el PDF.
Sesión: **jueves 26/11/2026** → entrega **03/12/2026**.

## 1. Apuntar en el laboratorio (en la hoja a mano que firma el profesor)

En la toma de datos solo se puede tener el guion, folios, bolígrafo y calculadora,
así que **llevad esta lista impresa o copiada en el guion**.

- [ ] **Sensibilidad del visor** en modo *Backing Volts* (último dígito de la
      pantalla, p. ej. 0,01 V).
- [ ] Dejar la lámpara **calentar un par de minutos** antes de empezar.
- [ ] **Ensayo 1 (sin diafragma)**: V_B de los 5 filtros (azul, verde, amarillo,
      naranja, rojo), con todas las cifras y el signo que marque el visor.
  - [ ] Para cada filtro: subir el voltaje de frenado hasta corriente nula
        (en la escala baja, de nA) y **luego** pasar a *Backing Volts* para leerlo.
  - [ ] Comprobar en el momento que V_B **baja** del azul al rojo. Si alguno
        no sigue el orden, repetirlo.
- [ ] **Ensayo 2 (con diafragma en la ranura estrecha)**: los mismos 5 filtros.
  - [ ] Apuntar **qué diafragma** (7, 10, 14 o 20 mm).
- [ ] Ver si la corriente no llega del todo a cero, o si la lectura **fluctúa**
      (sirve para «Fuentes de incertidumbre» y para la cuestión 2).
- [ ] Apuntar **quién ha asistido**: solo pueden firmar el informe quienes
      vinieron a la sesión.
- [ ] Que el profesor **firme o selle la hoja** antes de iros.

## 2. Al volver a casa

- [ ] `datos/p13-constantes.csv`: sensibilidad del visor y diámetro del diafragma.
- [ ] `datos/p13-medidas.csv`: los V_B de los dos ensayos, **tal cual** de la hoja
      (columnas `VB1_V` y `VB2_V`; el signo da igual, se usa el valor absoluto).
- [ ] **Cerrar Excel** si tienes abierto `datos/p13-graficas.xlsx`.
- [ ] `python codigo/p13_calculos.py` (calcula, hace las gráficas en Excel según
      el tutorial y comprueba ESTIMACION.LINEAL) y compilar.
- [ ] Mirar las gráficas: ¿los puntos están alineados? ¿h sale del orden de
      6,6·10⁻³⁴ J·s? Si sale algo raro, revisar errores al copiar los CSV antes de nada.

## 3. Rellenar en `P13-fotoelectrico.tex`

- [x] **Portada**: quitar a quien no haya asistido.
- [x] **Portada**: código de seguimiento **GTAXPY** (X = grupo de trabajo,
      Y = número de pareja), en `\codigo{...}`.
- [x] **Cuestión 1**: comparar φ y λ₀ con los valores de referencia
      (¿más cerca del Cs puro o del Ag–O–Cs?).
- [x] **Cuestión 2**: comentario propio sobre si los dos ensayos son
      comparables con sus errores.
- [x] **Conclusiones**: 3–4 líneas propias.

## 4. Antes de imprimir

- [x] Ningún **[FALTA…]** rojo en el PDF.
- [x] Cada sección dentro de su límite: Resumen 1 cara, Tratamiento 2,
      Análisis 2 (con datos de prueba cabe justo).
- [x] **Hoja original firmada** grapada al final.
- [ ] Entregar **impreso**, en la sesión de grupo de trabajo, **como mucho
      una semana** después de la toma de datos.
