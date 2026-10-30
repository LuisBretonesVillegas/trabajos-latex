# Criterios del profesor — Tecnologías Web

## SP4 (SP4-TW.tex)

Requisitos comunicados por el profesor (no vienen de un enunciado escrito en el proyecto):

- [ ] La web incluye **compra online**: botón «Comprar» en la cesta, junto al de «Solicitar presupuesto».
      Prevalece sobre las respuestas del cliente (P9, P16, P22: sin venta online ni precios publicados).
- [ ] El **precio se muestra** (imprescindible, como en otras webs de maquinaria pesada).
      Excepción decidida por el grupo: las máquinas que necesitan un precio a medida muestran
      «Precio: consultar». Si la cesta tiene alguna, no se puede comprar: solo solicitar presupuesto.
- [ ] Árbol del Visitante: desdoblar el primer nodo en «Venta y alquiler de maquinaria» y
      «Servicios para maquinaria».
- [ ] Árbol del Administrador: nombres más claros, p. ej. «Presupuestos solicitados» y
      «Seguimiento de pedidos».

## Diagramas de flujo (DiagramasDeFlujo-TW.tex)

Notación dada en clase (foto de la pizarra):

- [ ] Inicio: círculo, con el número de la página del árbol al lado (p. ej. «3.1»).
- [ ] Flujo: flechas.
- [ ] Operación: rectángulo.
- [ ] Elegir entre dos (o más) caminos: rombo con sus salidas etiquetadas (sí/no, opción de menú).
- [ ] Entrada/salida de datos: paralelogramo.
- [ ] Saltar a otra página o web: rectángulo con doble barra lateral (p. ej. «Ir a 3.2»).
- [ ] Unión de caminos: círculo pequeño.
- [x] Un diagrama por página de cada rol (Visitante, Administrador y Cliente registrado),
      con la numeración del árbol del SP4. Las páginas de fase 2 van marcadas como tales.

### Revisión de los diagramas (comentarios del profesor, 27/10/2026)

- [x] Numeración de cada diagrama = número de su página en el árbol (Ø, 1, 1.1, 2…).
- [x] Llamar, WhatsApp y correo: caja simple (salen de la web), no doble caja.
- [x] Ninguna caja simple sin salida: van a una unión, a otro nodo, a un salto o a Fin.
- [x] Sin círculos de unión huérfanos (una sola entrada y una sola salida).
- [x] Cookies (antes 5): aviso en la primera visita + enlace «Configurar cookies» en el pie;
      «Volver a la página anterior» sustituido por «Volver a Inicio».
- [x] Fichas de servicio: el orden de los bloques refleja que las opciones están en la ficha.
- [x] Cesta: no se repiten origen y destino del transporte ya contratado (2.2).
- [x] Cesta en pasos: Cesta → Continuar → Entrega (portes) → Continuar → Datos → Pago.
- [x] Transporte: queda claro que va incluido en el precio (por eso el total no cambia).
- [x] Botones según el contenido de la cesta (rombo «¿Algún artículo a consultar?»).
- [x] Casilla de privacidad también en la rama de compra.
- [x] Página de confirmación («Gracias por su compra» / «Solicitud enviada») y salida a Inicio.
- [x] 4.1: aceptar el presupuesto y pagarlo son pasos distintos.
- [x] 4.1: primero aceptar / pedir otro / rechazar; la vigencia se comprueba al aceptar,
      y si ha caducado se pide otro sin dar motivo.
- [x] 4.1: «Esperar presupuesto» sustituido por avisar de que se ha solicitado + Fin.
- [ ] Próxima sesión (defensa): wireframe (a poder ser en HD), mockup y prototipo.
      Wireframe hecho (ver abajo); faltan el mockup y el prototipo.

## Wireframe (Wireframe-TW.tex)

Requisitos del profesor (comentarios del 27/10/2026) y decisiones del grupo:

- [x] Wireframe «a poder ser en HD»: alta fidelidad (textos reales, todos los campos y botones,
      tamaños a escala), sin color ni fotos.
- [x] Barra de pasos visible en el proceso de compra (Cesta, Entrega, Datos, Pago).
- [x] Coherente con los diagramas de flujo corregidos (misma numeración y mismos flujos).
- [x] Visitante y Administrador (decisión del grupo; Cliente registrado, fase 2, fuera).
- [x] Escritorio (1280 px) y móvil (375 × 812 px) de cada página.
