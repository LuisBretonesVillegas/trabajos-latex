# P2 — Lo que falta

Informe: `P2-coaxial.tex`. Todo lo que falta sale en rojo como **[FALTA…]** en el PDF.
Sesión: **fecha por confirmar** → entrega una semana después.

## 1. Apuntar en el laboratorio (en la hoja a mano que firma el profesor)

En la toma de datos solo se puede tener el guion, folios, bolígrafo y calculadora,
así que **llevad esta lista impresa o copiada en el guion**.

**Montaje y aparatos**
- [ ] **Modelo del voltímetro** (marca y modelo, en la carcasa). Escala:
      **20 V en alterna** (V~).
- [ ] **Sensibilidad** del voltímetro en esa escala = último dígito (p. ej. 0,01 V).
- [ ] **Sensibilidad de la plantilla** del fondo (división más pequeña: ¿1 mm? ¿5 mm?).
- [ ] **Coordenadas del centro** del electrodo central (x, y) en la plantilla.
- [ ] **Diámetro del electrodo central** (varilla) y **diámetro del aro**.
- [ ] El **aro conectado a COM** (potencial cero), como dice el guion.

**Medidas**
- [ ] **Potencial de cada electrodo** pinchando en él con la sonda: hilo
      (V_h, con todas las cifras) y aro (debería dar 0).
- [ ] Equipotenciales de **3, 4, 5, 6, 8, 10 y 12 V**: para cada una,
      **unos 8 puntos (x, y)** repartidos **alrededor** del hilo (cada 45° más o
      menos), no todos por el mismo lado.
  - [ ] Las de 10 y 12 V están **muy pegadas al hilo**: apuntad las
        coordenadas con el máximo cuidado (con la sonda vertical).
  - [ ] Ir marcando los puntos **también en el papel de plantilla** y, al
        final, trazar cada línea a mano **etiquetada con su valor** (Parte 1).
- [ ] **Potencial en 4–5 puntos exteriores** al aro (x, y, V), por distintos lados.
- [ ] **Campo fuera del aro (método c)** — necesita **dos puntas** a la vez:
  - [ ] Pasar el cable COM del aro a una **segunda punta** y sujetar las dos
        puntas juntas a una **separación fija** (p. ej. 1 cm). Apuntad la
        separación.
  - [ ] En un punto exterior (x, y), **girar las puntas** hasta leer la
        **mayor** diferencia de potencial: apuntad ΔV_max.
  - [ ] Si no os dejan cambiar el COM o no hay segunda punta, **preguntad al
        profesor** cómo quiere que se mida el campo exterior.
- [ ] Ver si el cable que alimenta el hilo **deforma** alguna línea y si las
      lecturas **fluctúan** (sirve para «Fuentes de incertidumbre»).
- [ ] **Fecha** de la sesión.
- [ ] Apuntar **quién ha asistido**: solo pueden firmar el informe quienes
      vinieron a la sesión.
- [ ] Que el profesor **firme o selle la hoja** antes de iros.

## 2. Al volver a casa

- [ ] `datos/p2-constantes.csv`: una línea `clave,valor` por dato (sensibilidades,
      centro, diámetros, V_h, V_aro, separación de las puntas, ΔV_max y el
      punto exterior).
- [ ] `datos/p2-medidas.csv`: todos los puntos `V,x,y`, **tal cual** de la hoja.
- [ ] `datos/p2-exterior.csv`: los puntos exteriores `x,y,V`.
- [ ] (Opcional) `datos/p2-campo.csv`: entre qué dos equipotenciales se calcula
      el campo interior (por defecto 10–8 V y 4–3 V).
- [ ] **Cerrar Excel** si tienes abierto `datos/p2-graficas.xlsx`.
- [ ] `python codigo/p2_calculos.py` (calcula, hace las gráficas en Excel según
      el tutorial y comprueba ESTIMACION.LINEAL) y compilar.
- [ ] Mirar las gráficas: ¿las equipotenciales son circunferencias centradas
      en el hilo? ¿V frente a ln r sale recta? Si algún punto se va mucho,
      revisar errores al copiar el CSV antes de nada.

## 3. Rellenar en `P2-coaxial.tex`

- [ ] **Portada**: fecha de realización y de entrega (+1 semana).
- [ ] **Portada**: quitar a quien no haya asistido; revisar el código de
      seguimiento (`GTB3P7`, el mismo que en P7 y P13).
- [ ] **Resumen**: modelo del voltímetro (FALTA de «Material»).
- [ ] **Bibliografía**: buscar en un ejemplar del Tipler–Mosca, vol. 2, 6.ª ed.
      (biblioteca), la **página** donde sale el potencial de una carga lineal o
      de un cable coaxial (capítulo de potencial eléctrico). Si usáis otro
      libro (el de la asignatura, Serway…), cambiad título, autor, edición y
      página.
- [ ] **Forma de las equipotenciales**: comentar si alguna línea sale deformada.
- [ ] **Conclusiones**: 3–4 líneas propias.
- [ ] Repasar las frases del análisis con los números reales (p. ej. que E
      disminuye hacia el aro).

## 4. Antes de imprimir

- [ ] Ningún **[FALTA…]** rojo en el PDF.
- [ ] Cada sección dentro de su límite: Resumen 1 cara, Tratamiento 2,
      Análisis 2 (con datos de prueba cabe).
- [ ] **Hoja original firmada** y **papel de plantilla dibujado** grapados al final.
- [ ] Entregar **impreso**, en la sesión de grupo de trabajo, **como mucho
      una semana** después de la toma de datos.
