# P7 — Lo que falta

Informe: `P7-generador.tex`. Todo lo que falta sale en rojo como **[FALTA…]** en el PDF.

## 1. Apuntar en el laboratorio (en la hoja a mano que firma el profesor)

En la toma de datos solo se puede tener el guion, folios, bolígrafo y calculadora,
así que **llevad esta lista impresa o copiada en el guion**.

- [ ] **Modelo de los dos polímetros** (marca y modelo, está en la carcasa).
- [ ] **Escala usada** en cada uno (p. ej. amperímetro 200 mA, voltímetro 20 V).
- [ ] **Sensibilidad** de cada uno en esa escala = último dígito de la pantalla
      (ΔI en mA, ΔV en V).
- [ ] Tipo de **generador** (fuente de alimentación, pila o batería) y, si lo
      pone, su modelo.
- [ ] **V0** en circuito abierto (quitando un cable del amperímetro), con todas
      las cifras de la pantalla.
- [ ] **10 parejas (I en mA, V en V)** recorriendo **todo** el reóstato, de un
      extremo al otro.
  - [ ] Que haya varios puntos **cerca de R ≈ r**, es decir, donde V ≈ V0/2:
        ahí está el máximo de potencia (cuestión 4). Si todos los puntos caen
        lejos, la gráfica de potencia no enseña el máximo.
- [ ] **Comprobar en el momento** con la calculadora `(V0 − V)/I` en 3–4 filas:
      debe salir más o menos lo mismo. La fila que se desvíe mucho, se repite
      antes de irse.
- [ ] (Extra) Volver a medir **V0 al terminar**, para ver si el generador ha
      derivado.
- [ ] Ver si alguna lectura **fluctúa** mucho o si algo se **calienta**
      (sirve para «Fuentes de incertidumbre»).
- [ ] **Fecha** de la sesión.
- [ ] Apuntar **quién ha asistido**: solo pueden firmar el informe quienes
      vinieron a la sesión.
- [ ] Que el profesor **firme o selle la hoja** antes de iros.

## 2. Al volver a casa

- [ ] `datos/p7-constantes.csv`: V0, ΔV0, ΔI, ΔV.
- [ ] `datos/p7-medidas.csv`: las 10 parejas, copiadas **tal cual** de la hoja.
- [ ] **Cerrar Excel** si tienes abierto `datos/p7-graficas.xlsx`.
- [ ] Ejecutar `python codigo/p7_calculos.py` (calcula, hace las gráficas en
      Excel según el tutorial y comprueba ESTIMACION.LINEAL) y compilar.
      Puedes abrir `datos/p7-graficas.xlsx` para ver las gráficas y el ajuste.
- [ ] Mirar las dos gráficas: ¿están los puntos alineados en V–I? ¿El máximo de
      P cae cerca de R/r = 1? Si sale algo raro, revisar la errata en los CSV
      antes de nada.

## 3. Rellenar en `P7-generador.tex`

- [ ] **Portada**: fecha de realización y fecha de entrega (+1 semana).
- [ ] **Portada**: código de seguimiento **GTAXPY** (X = grupo de trabajo,
      Y = número de pareja/grupo).
- [ ] **Portada**: quitar a quien no haya asistido a la sesión.
- [ ] **Resumen**: modelo de los polímetros (sustituir el FALTA de «Material»)
      y, si se sabe, el del generador.
- [ ] **Cuestión 1**: comentario propio comparando los dos métodos con los
      números reales.
- [ ] **Cuestión 4**: confirmar viendo la gráfica que el máximo cae en
      R/r ≈ 1 (o explicar por qué no).
- [ ] **Conclusiones**: 3–4 líneas propias.

## 4. Antes de imprimir

- [ ] Ningún **[FALTA…]** rojo en el PDF.
- [ ] Cada sección dentro de su límite: Resumen 1 cara, Tratamiento 2,
      Análisis 2. Con 10 filas de datos cabe.
- [ ] **Hoja original firmada**: graparla en la última página (y quitar del
      `.tex` la página de «Hoja de toma de datos»), o escanearla como
      `figuras/p7-hoja-datos.pdf`.
- [ ] Entregar **impreso**, en la sesión de grupo de trabajo, **como mucho
      una semana** después de la toma de datos.
