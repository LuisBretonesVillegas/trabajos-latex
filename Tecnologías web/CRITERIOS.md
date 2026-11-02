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
- [x] Los tres perfiles: Visitante, Administrador y Cliente registrado (fase 2), a petición del profesor.
- [x] Escritorio (1280 px) y móvil (375 × 812 px) de cada página.

## Evaluación de la fase de DISEÑO (hoja de evaluación del profesor)

Cada criterio se puntúa de 1 a 10 (el 10 equivale a 5 puntos de 50 en total).
La hoja de evaluación solo rellena la columna «Evaluación»; el resto se calcula solo.

| Peso | Criterio |
|-----:|----------|
| 5 % | Árbol de contenidos de los tres perfiles (claras cuántas páginas tiene cada árbol y qué información contienen) |
| 5 % | Diagrama de flujo de usuario para los tres perfiles, con todos los elementos discriminadores de flujo presentes: menús, botones, etc. |
| 5 % | Wireframes para todas las páginas de los tres perfiles (notación clara, tamaños adecuados, evitar corte de pantalla) |
| 5 % | Mockups con diseño gráfico elegante: buena combinación de colores, tipos de letra, fotografías atractivas, etc. |
| 5 % | Mockup de la página de inicio con aspecto bonito que realza la marca del cliente y con información dinámica (noticias, productos destacados, etc.) que cambia con el tiempo |
| 5 % | Mockup de la tienda o catálogo de productos/servicios de fácil navegación, con menú de diferentes categorías, filtros de búsqueda y ficha de cada producto diseñada de manera clara |
| 5 % | Si se usa carrito: es usable y están claros para el usuario los pasos a realizar para el pago |
| 5 % | Perfil de administrador con menú y submenús que indican claramente las operaciones que puede realizar |
| 5 % | Los prototipos muestran una navegación clara y fluida por toda la web y sin puntos muertos |
| 5 % | Otras valoraciones: evaluación del diseño por el cliente |

Checklist (estado según el repositorio):

- [x] Árbol de contenidos de los tres perfiles (entregado; pendiente de revisión del profesor).
- [x] Diagramas de flujo de los tres perfiles, revisados con los comentarios del 27/10/2026.
- [x] Wireframes de **todas las páginas de los tres perfiles**: Visitante, Administrador (incluidas
      5 a 6.1, fase 2) y Cliente registrado (\O a 3), en escritorio y móvil (Wireframe-TW.tex).
- [ ] Mockups con diseño gráfico elegante (colores, tipografías, fotografías).
- [ ] Mockup de la página de inicio con información dinámica (noticias, productos destacados).
- [ ] Mockup de la tienda/catálogo: menú de categorías, filtros de búsqueda y ficha de producto.
- [x] Carrito usable con pasos claros hasta el pago (diagramas y wireframe: barra de pasos).
- [x] Perfil de administrador con menú y submenús claros (wireframe del Administrador).
- [ ] Prototipos con navegación clara y fluida y sin puntos muertos.
- [ ] Evaluación del diseño por el cliente.

## Criterios de evaluación de páginas web (PDF «SP 4 Criterios Evaluacion Web»)

Documento del profesor: cómo se evalúa una web en seis ejes. Se aplica al diseño de la web
de Hermagas (wireframes, mockups, prototipos). Sin checklist de entrega propia: se usa como
guía de lo que se va a mirar. Sin marcar hasta revisarlo contra el diseño.

### Accesibilidad (herramienta: Examinator, WCAG 2.0, nota 1-10)
- [ ] Principios WCAG: perceptible, operable, comprensible y robusto.

### Usabilidad (cuestionario de 25 puntos, nota 1-10)
Accesibilidad:
- [ ] Tiempo de carga razonable (no más de 2 s).
- [ ] Contraste alto entre texto y fondo.
- [ ] Tamaño y espaciado de letra no demasiado pequeños.
- [ ] Flash y plugins no estándar, solo esporádicamente.
- [ ] Imágenes con texto ALT.
- [ ] Página 404 personalizada con enlace a la página principal.

Identidad:
- [ ] Logotipo bien colocado (arriba a la izquierda).
- [ ] La página inicial recoge claramente el propósito de la empresa.
- [ ] La página de inicio se «digiere» en 5 s.
- [ ] Acceso fácil a información de la empresa (antigüedad, nombres, localización, referencias).
- [ ] Contacto con el máximo de opciones: teléfono, correo, formulario, dirección física.

Navegación:
- [ ] Menú de navegación principal siempre presente.
- [ ] Etiquetas de navegación claras y concisas.
- [ ] Entre 4 y 7 opciones por menú.
- [ ] El logo es un enlace a la página principal.
- [ ] Enlaces coherentes y fácilmente identificables.
- [ ] Botón y formulario de búsqueda visibles, con resultados relevantes.

Contenido:
- [ ] Encabezados claros y descriptivos.
- [ ] Información importante visible sin desplazarse verticalmente.
- [ ] Estilos y colores coherentes.
- [ ] Negrita muy esporádica.
- [ ] Anuncios bien integrados y discretos.
- [ ] Página principal concisa, sin argot innecesario.
- [ ] URLs significativas y comprensibles.
- [ ] Títulos de página descriptivos, únicos y relevantes.

### Adaptabilidad (herramienta: prueba de optimización para móviles de Google)
- [ ] Diseño web adaptable (responsive) a distintos dispositivos. (Wireframe: escritorio y móvil.)

### Redes sociales (Twitter, Facebook, LinkedIn, YouTube, Flickr)
- [ ] Presencia en redes sociales con enlaces a los perfiles.

### Posicionamiento SEO (herramienta: SeoSiteCheckup, nota)
- [ ] Interno: diseño adaptable, contenidos de calidad, estructura funcional, títulos únicos y
      descripciones pertinentes, accesibilidad, enlazado interno, URLs con palabras clave,
      carga rápida, etiquetado correcto, HTML5 con sus secciones.
- [ ] Externo: enlaces desde otras webs, redes sociales, directorios, foros.

### Buenas prácticas (criterio subjetivo)
- [ ] Nombre/acrónimo, título, descripción y palabras clave de la web.
- [ ] Dominio propio o subdominio.
- [ ] Datos de contacto en el pie y enlace «Contacto» (mapa o formulario).
- [ ] Mapa del sitio.
- [ ] Logotipo propio arriba a la izquierda.
- [ ] Eslogan.
- [ ] Cabecera con idioma, búsqueda, mapa web y contacto.
- [ ] Menú horizontal de dos niveles, visible al desplazarse.
- [ ] Imágenes de calidad a todo el ancho, con lema.
- [ ] Vídeo promocional.
- [ ] Sin banners a contenidos externos.
- [ ] Pie de página en tres columnas (contacto, mapa, redes, copyright).
- [ ] Aspectos legales: «Aviso legal» y «Protección de datos».
- [ ] Iconos de redes sociales en cabecera o pie.
- [ ] Botón «Ir arriba».
- [ ] Selector de idioma.
- [ ] Noticias y eventos.
