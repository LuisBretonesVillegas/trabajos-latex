# Criterios del profesor — Tecnologías Web

## SP4 (SP4-TW.tex)

Requisitos comunicados por el profesor (no vienen de un enunciado escrito en el proyecto):

- [x] La web incluye **compra online**: botón «Comprar» en la cesta, junto al de «Solicitar presupuesto».
      Prevalece sobre las respuestas del cliente (P9, P16, P22: sin venta online ni precios publicados).
- [x] El **precio se muestra** (imprescindible, como en otras webs de maquinaria pesada).
      Excepción decidida por el grupo: las máquinas que necesitan un precio a medida muestran
      «Precio: consultar». Si la cesta tiene alguna, no se puede comprar: solo solicitar presupuesto.
- [x] Árbol del Visitante: desdoblar el primer nodo en «Venta y alquiler de maquinaria» y
      «Servicios para maquinaria».
- [x] Árbol del Administrador: nombres más claros, p. ej. «Presupuestos solicitados» y
      «Seguimiento de pedidos».

### Cambio del 08/11/2026: cuenta obligatoria para pedir presupuesto (decisión del grupo)

- [x] Ya no hay fase 2: Cliente registrado y las páginas 5 a 6.1 del Administrador son de la versión 1.
- [x] Para pedir un presupuesto hay que tener cuenta. 4.1 del Visitante pasa a ser «Acceso de clientes:
      iniciar sesión o crear cuenta» (desde «Acceder», en la cabecera, o desde la cesta).
- [x] El presupuesto se acepta, se negocia o se paga en 1.1 del Cliente registrado (antes 4.1 del Visitante).
- [x] Aplicado en SP4 (árboles, funcionalidades, contenidos y tabla de cambios), diagramas, wireframes y ppt.
- [x] Prototipo de Figma: «Acceder» en la cabecera, 4.1 Acceso de clientes (desde «Acceder» y desde la cesta),
      área del Cliente registrado (Ø, 1, 1.1, 2, 2.1 y 3) y Administrador sin marcas de fase 2.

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
      con la numeración del árbol del SP4.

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
- [x] Aceptar el presupuesto y pagarlo son pasos distintos (antes en 4.1; desde el 08/11/2026, en 1.1 del Cliente registrado).
- [x] 1.1 del Cliente: primero aceptar / pedir otro / rechazar; la vigencia se comprueba al aceptar,
      y si ha caducado se pide otro sin dar motivo.
- [x] 1.1 del Cliente: «Esperar presupuesto» sustituido por avisar de que se ha solicitado + Fin.
- [x] Próxima sesión (defensa): wireframe (a poder ser en HD), mockup y prototipo.
      Wireframe, mockup y prototipo hechos (mockup y prototipo en Figma).

## Wireframe (Wireframe-TW.tex)

Requisitos del profesor (comentarios del 27/10/2026) y decisiones del grupo:

- [x] Wireframe «a poder ser en HD»: alta fidelidad (textos reales, todos los campos y botones,
      tamaños a escala), sin color ni fotos.
- [x] Barra de pasos visible en el proceso de compra (Cesta, Entrega, Datos, Pago).
- [x] Coherente con los diagramas de flujo corregidos (misma numeración y mismos flujos).
- [x] Los tres perfiles: Visitante, Administrador y Cliente registrado, a petición del profesor.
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
- [x] Wireframes de **todas las páginas de los tres perfiles**: Visitante, Administrador (\O a 6.1)
      y Cliente registrado (\O a 3), en escritorio y móvil (Wireframe-TW.tex).
- [x] Mockups con diseño gráfico elegante (colores, tipografías, fotografías). En Figma.
- [x] Mockup de la página de inicio con información dinámica (noticias, productos destacados).
- [x] Mockup de la tienda/catálogo: menú de categorías, filtros de búsqueda y ficha de producto.
- [x] Carrito usable con pasos claros hasta el pago (diagramas y wireframe: barra de pasos).
- [x] Perfil de administrador con menú y submenús claros (wireframe del Administrador).
- [x] Prototipos con navegación clara y fluida y sin puntos muertos. En Figma.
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
- [x] Selector de idioma. (ES/EN, 30/11/2026)
- [ ] Noticias y eventos.

## Presentación y defensa de la fase de Diseño (correo del profesor, 07/11/2026)

**Cuándo:** lunes 9 de noviembre de 2026, de 9 a 15 h, en el aula habitual. Vale la mitad de la
nota de la asignatura. Llegar 5 min antes de las 9.
**Quién presenta:** uno del equipo, elegido por sorteo: **todos** deben preparársela.
**Duración:** 15 min de presentación como máximo + 5 min de preguntas.

### Parte 1: presentación (ppt), 10 min
- [ ] Una diapositiva: **quién es el cliente** (los compañeros no lo conocen).
- [ ] Una diapositiva: **por qué necesita la web y qué beneficios espera** al ponerla en explotación.
- [ ] El resto sigue un **índice alineado con los criterios de la rúbrica**, en su orden.
- [ ] Empezar por los **tres árboles de contenidos** (completos).
- [ ] Diagramas de flujo: **un par de ejemplos**.
- [ ] Wireframes: **un par de ejemplos**.
- [ ] Tener a mano **todos** los diseños (diagramas y wireframes completos) por si el profesor los pide.

### Parte 2: prototipo en movimiento, 5 min
- [x] Prototipo navegable (puede ser en Figma).
- [ ] Se evalúan los **mockups** (diseño gráfico) y la **navegabilidad** entre páginas, sin puntos muertos.

### Nota del cliente (5 %)
- [ ] Presentar los diseños al cliente antes del **16 de noviembre de 2026**.
- [ ] Nota **numérica de 1 a 10**: sin número cuenta como 0, aunque los comentarios sean buenos.
- [ ] **Vídeo de unos 30 s** del cliente diciendo la nota y por qué la da.
- [ ] Comunicar la nota a los profesores.

### Durante la sesión
- [ ] Cada uno descarga la **rúbrica** y evalúa a los demás equipos; solo se editan los valores en rojo.
- [ ] Poner en común y entregar **una evaluación por equipo** a los profesores.

## SP5: tecnologías de programación del frontend (SP5-Frontend.tex y carpeta web/)

Extraído del enunciado «SP 5 Tecnologías de programación del frontend» (PDF del profesor, 16/11/2026).
Entregable: **ENTREGABLE 5: Análisis de los stacks tecnológicos**. Dura 3 sesiones.
El código de la web está en `web/`; el informe, en `SP5-Frontend.tex`.

### Acciones que pide el enunciado

- [x] Buscar cuál es la tecnología más adecuada para implementar el frontend de manera nativa
      (HTML, CSS, JavaScript) y aprender a programar con ellas. (SP5, apartado 2)
- [x] Implementar el diseño del paso anterior para la web del cliente con HTML, CSS y JavaScript.
      Hechas las 46 páginas de los tres perfiles (tabla del apartado 4.3 del SP5). Lo que depende
      del servidor (cesta, sesión, guardar datos) no funciona todavía: es del backend.
- [x] Explicar qué es un stack tecnológico, cuáles son los más extendidos y qué recomiendan
      los expertos. (SP5, apartado 3)
- [x] Diseñar formularios y definir todos los filtros de la información de entrada, e
      implementarlos con estas tecnologías. (SP5, apartado 5; `web/js/validacion.js`)
      Hechos los de todas las páginas (tabla de filtros del apartado 5.3).
- [x] Buscar si es preferible programar los filtros en el cliente o en el servidor y qué
      tecnologías existen para cada uno. (SP5, apartado 6)
- [x] Definir las medidas de seguridad contra ataques incrustados en la información de entrada.
      (SP5, apartado 7; las del servidor quedan para el backend)
- [x] Diseñar menús según la cantidad de información que contienen. (SP5, apartado 8.1)
- [x] Menú lateral con varios niveles de subopciones desplegables y retráctiles.
      (SP5, apartado 8.3; `web/admin/index.html` y `web/js/admin.js`)
- [x] Incluir capas (div) en los menús y donde sea adecuado. (SP5, apartado 9)

### Decisiones del grupo para la implementación (16/11/2026)

- [x] **Panel del Administrador: todas las operaciones en el submenú lateral.** El submenú de la
      izquierda recoge todo lo que se puede hacer en cada sección. Las acciones NO van en cada fila
      de los listados: en lugar de un «Editar» por máquina hay una subopción «Editar máquinas» que
      lleva a elegir la máquina y a su formulario. Lo mismo para servicios, trabajos, presupuestos,
      pedidos, clientes y alquileres.
      Hecho en el menú lateral y en las 20 páginas de `web/admin/` (SP5, apartado 8.3): los listados
      son de consulta y cada operación tiene su página. Publicar, ocultar y destacar se hacen dentro
      del formulario de edición. Cambia respecto al mockup y al wireframe entregados.
- [x] **Compra en cuatro pasos** (Cesta, Entrega, Datos y Pago), como la barra de pasos y el
      diagrama de flujo. El mockup ponía «Comprar» en el paso de entrega y no tenía pantalla de
      datos: se ha añadido `cesta-datos.html`. Decisión tomada al programar; revisar si se prefiere
      el flujo del mockup.
- [x] **Las páginas se montan con Node.js** (`web/herramientas/montar.js`): se editan los ficheros
      de `web/plantillas/`, no los `.html` ya montados.
- [x] Orden de las tandas: fichas de máquina y servicios → cesta → contacto, legal, mapa y 404 →
      área del Cliente → resto del Administrador.
- [x] La cesta y el inicio de sesión **no funcionan por ahora** (sin simularlos): se programan las
      páginas, y la lógica llega con el backend.
- [x] ~~Backend decidido: Node.js (con Express) + MySQL, no PHP (cambio del 16/11/2026).~~
      Sustituido por el requisito del 23/11/2026 (siguiente punto).
- [x] **Backend en PHP** (lo han indicado los profesores, 23/11/2026): PHP + MySQL (LAMP).
      Prevalece sobre la decisión del grupo del 16/11/2026. SP5 adaptado el 30/11/2026: stack
      (apartado 3.5, con el cambio explicado), puntos fuertes y débiles, estado, ficheros `.php`,
      marcos con `require` en lugar de `montar.js`, filtros en el servidor, tabla de seguridad,
      registro, siguientes tandas y fuentes. Los listados apuntan a los ficheros actuales.
- [ ] Datos reales de Hermagas (teléfono, correo, dirección, horario, razón social y CIF):
      llegarán más adelante. Mientras tanto se usan los de relleno del mockup.
- [x] ~~El profesor no ha dado todavía rúbrica de la fase de implementación.~~ Dada el 30/11/2026:
      sección «EVALUACIÓN FINAL» al final de este fichero.

### Resultados de aprendizaje que se pueden comprobar en el informe

- [x] Aportar e investigar nuevas fuentes de información. (SP5, apartado 11)
- [x] Identificar y justificar los puntos fuertes y débiles de la solución. (SP5, apartado 3.6)

### Formato de entrega

- [x] Informe en PDF con la solución de equipo (`build/SP5-Frontend.pdf`).
- [x] Este subproblema **no lleva ppt** (confirmado por el grupo el 16/11/2026). La primera parte
      ya está entregada.
- [ ] Entregar en la Actividad correspondiente dentro de su plazo (fecha sin confirmar).
- [ ] Preparar la presentación en clase de la última sesión (grupos elegidos al azar).

## SP6: lenguajes de servidor, servidores web y hosting

Extraído del enunciado «SP 6 ¿Qué lenguajes y servidores web puedo utilizar?» (PDF del profesor).
Dos sesiones: la primera parte (lenguajes y servidores web) y la segunda (hosting comercial).
Las fechas del plan de trabajo del PDF son de 2020 (plantilla antigua): **fechas reales sin confirmar**.

### Acciones que pide el enunciado (las cuatro primeras van en negrita en el PDF)

Informe: `SP6-Servidores.tex` (PDF en `build/SP6-Servidores.pdf`), empezado el 23/11/2026.

- [x] Principales lenguajes para programar en el servidor (backend); qué es un *framework* de
      desarrollo; comparar los más extendidos hoy. (SP6, apartado 2)
- [x] ¿Hay correspondencia entre el lenguaje del servidor, el sistema operativo y el servidor web?
      (SP6, apartado 3)
- [x] Explicar cómo funciona un servidor web. (SP6, apartado 4)
- [x] Características de las aplicaciones que se pueden instalar como servidor web: informe comparativo.
      (SP6, apartado 5)
- [x] Elegir un servidor web de desarrollo acorde con la tecnología elegida: **XAMPP 8.2** (Apache,
      PHP 8.2 y MariaDB), decidido el 23/11/2026. Justificado en el SP6, apartado 6.
- [ ] Instalarlo en el ordenador de **cada miembro** del equipo. Hecho en el de Luis (23/11/2026);
      faltan los otros dos (instrucciones en Guia-Equipo.tex, apartado «El servidor de desarrollo: XAMPP»).
- [ ] Publicar la web del cliente en uno de los servidores de desarrollo y diseñar un procedimiento
      para que **todos los miembros** puedan actualizarla. Procedimiento hecho (SP6, apartado 8:
      git + FTP al hosting gratuito como servidor común). Cuenta del hosting: Pablo (decisión del
      grupo del 11/12/2026), que también la sube. Falta publicarla y dar acceso al repositorio de
      GitHub a Natalia y Pablo.
- [x] Informe: tipos de servidor que se pueden contratar (compartido, VPS, dedicado, cloud) y
      servicios habituales de un hosting comercial (dominios, copias de seguridad, cloud…) que debe
      conocer el cliente. (SP6, apartado 9)
- [x] Buscar hostings comerciales y compararlos para aconsejar al cliente el más adecuado.
      (SP6, apartado 10: Raiola, Webempresa, Hostinger, SiteGround e InfinityFree; precios de sus
      webs oficiales del 23/11/2026. IONOS no se pudo consultar: su página daba error.)
- [x] Informe para el cliente sobre el hosting recomendado: costes y condiciones de mantenimiento.
      (SP6, apartado 11: Raiola Networks, Hosting SSD Inicio; primer año 66,50 € con IVA y dominio.)
- [ ] «En su caso», contratar el hosting y alojar la web del cliente (y en entregables: «servicio de
      hosting comercial contratado y web publicada»). **Aclarado por el profesor (30/11/2026): vale
      un hosting gratuito, pero tiene que ser profesional.** Pendiente: qué cuenta como
      «profesional» y si InfinityFree lo es (se encarga de buscarlo un compañero). Decisión del
      grupo del 11/12/2026: **Oracle Cloud** (máquina virtual gratuita «Always Free», más profesional
      que InfinityFree), con `servidor/instalar-oracle.sh`; lo publica Pablo. Antes: InfinityFree. Pasos en el SP6, apartado 12. Estado a 23/11/2026: cuenta
      creada (`hermagas.ct.ws`) y base de datos importada en utf8mb4. Falta: poner la contraseña en
      `config.local.php` y subirlo a `htdocs/php/`, subir el contenido de `web/` a `htdocs`,
      activar el SSL, comprobar la web y poner su dirección en el SP6 (apartado 12).

### Sesión 1: revisión de lo del SP5 por el profesor

- [x] El profesor revisa menú, formularios, filtros **e idioma** (sitemaps, frames, roadmap UX).
      Selector ES/EN hecho el 30/11/2026 (SP5, apartado «Idioma»; guía, «La web en dos idiomas»).
      Parte pública, accesos, cesta y área del cliente; el panel del Administrador, solo en español.
- [x] Programación en JavaScript de formularios, menús, filtros **e idioma** (SP5).

### Entregables

- [x] PowerPoint: comparativa de tecnologías de programación en servidor y comparativa de
      servidores web y sus características (en negrita en el PDF).
      `presentaciones/SP6-1-Lenguajes-y-servidores.pptx` (12 diapositivas, con notas del orador).
- [x] PowerPoint: comparativa de tipos de hosting comercial y servicios que suelen ofrecer.
      `presentaciones/SP6-2-Hosting.pptx` (11 diapositivas, con notas del orador).
      Los dos se generan con `codigo/sp6-presentaciones.js` (ver la guía del equipo).
- [x] Informe: hostings comerciales disponibles para la tecnología de la web, coste de contratación,
      crecimiento y mantenimiento. (SP6, apartados 10 y 11)
- [ ] Servidor web de desarrollo instalado en el ordenador de cada miembro y un servidor común para
      publicar la web y actualizarla.
- [ ] Hosting comercial contratado y web publicada (ver ambigüedad arriba).
- [ ] Publicado en el portafolio como máximo **7 días después** de cada sesión.

## SP7: acceso a la base de datos (capa de lógica y de datos)

Extraído del enunciado «SP 7 Acceso a la BD» (PDF del profesor). Tres sesiones; fechas del PDF
de 2020, **reales sin confirmar**. Base de datos de partida: `HermagasSLTW.sql` (en Descargas,
no está en el proyecto) y su diagrama `Hermagas Diagrama.png`.

### Objetivo (enunciado): la web debe poder

- [x] Guardar los usuarios y sus perfiles de acceso, y distinguirlos al iniciar sesión
      (Visitante, Cliente registrado, Administrador). `php/usuarios.php`, 23/11/2026.
- [x] Guardar los usuarios nuevos que se registren (`acceso.php` y `acceso-cesta.php`, 23/11/2026).
- [x] Dar de alta productos (máquinas con fotos, servicios, trabajos, clientes y alquileres):
      panel del Administrador, `php/panel.php` y `php/panel-formularios.php` (11/12/2026).
- [x] Recuperar información para editarla y volver a guardarla (y borrarla): «Editar…» del panel,
      con el registro pedido por AJAX a `admin/api.php` (11/12/2026).
- [x] Recuperar información para hacer listados (productos, clientes, etc.): parte pública
      (`php/catalogo.php`, 23/11/2026) y listados del panel y del área del cliente (11/12/2026).

### Acciones que pide el enunciado

- [x] Buscar las aplicaciones de bases de datos disponibles y elegir una compatible con el resto
      de tecnologías. Elegida **MariaDB**; comparativa de siete sistemas en `SP7-BaseDatos.tex`
      (apartado 2) y en el PowerPoint (11/12/2026).
- [x] Diseñar la estructura de la base de datos con los requisitos del cliente: v2 de 25 tablas,
      repasada contra las 46 páginas (`SP7-BaseDatos.tex`, apartado 3). `HermagasSLTW.sql` del
      profesor no está en el proyecto: se partió de la del grupo (`bd/hermagas-original.sql`).
- [x] Diseñar la base de datos para una web **en varios idiomas**: tabla `idiomas` y tablas
      `*_textos` por idioma en `bd/hermagas.sql` (23/11/2026). Idiomas: español e inglés.
- [x] Definir la lógica y el acceso a la base de datos del **carrito de la compra**: cesta en la
      sesión y solicitud de presupuesto (23/11/2026); compra en cuatro pasos (11/12/2026).
      Protocolo en `SP7-BaseDatos.tex` (apartado 6) y en el PowerPoint.
- [x] Programar el **pago** con los medios más habituales, **al menos con tarjeta de crédito**:
      pasarela simulada tipo Redsys con respuesta firmada HMAC-SHA256 (`php/compra.php`,
      `pasarela/`, `cesta-pago.php`, 11/12/2026). Medios de pago comparados en el informe
      (apartado 7.1): solo se programa tarjeta.
- [x] Reordenar una lista de productos por varios criterios **sin consultar la base de datos**:
      la lista llega entera con `js/maquinas.php` y `catalogo.js` ordena y filtra en el navegador.
      Informe, apartado 8, y PowerPoint.
- [x] Buscar cómo abrir una sesión para comunicar la capa lógica con la base de datos: PDO con
      consultas preparadas, en `web/php/bd.php`. Informe, apartado 5, y PowerPoint.
- [x] Programar toda la capa lógica para cumplir todos los requisitos del cliente: panel,
      compra y pago, área del cliente y formulario de contacto (11/12/2026). No se mandan correos.

### Decisiones del grupo para el SP6 y el SP7 (23/11/2026)

- [x] Backend en **PHP con `require`** de los marcos: las 46 páginas pasan a `.php` y se retira
      `montar.js` (comprobado que generan el mismo HTML).
- [x] Pago con tarjeta mediante una **pasarela simulada** propia (tipo Redsys).
- [x] Publicar en un **hosting gratuito** con PHP y MySQL; el informe recomienda el de pago.
- [x] Web en **español e inglés**.
- [x] Base de datos v2 en `bd/hermagas.sql` (la original del grupo, en `bd/hermagas-original.sql`).
- [ ] **Pendiente de confirmar por el grupo** (fase 4, 23/11/2026): el transporte entra en la
      cesta **sin precio** («según los km, desde» el mínimo), porque la web no calcula distancias;
      con un transporte en la cesta solo se puede pedir presupuesto. Alternativa: cobrar el mínimo.

### Plan de trabajo

- [ ] Sesión 9: tres equipos presentan su solución del SP7.
- [ ] Sesión 10: cada equipo presenta el diseño de su capa de presentación y de su base de datos.
- [ ] Sesión 11: se consensúa la rúbrica de evaluación del problema global (añadirla aquí cuando exista).

### Entregables

- [x] PowerPoint: bases de datos disponibles y su comparación; protocolo del carrito y del pago
      (incluidos los medios de pago); estructura de base de datos para web multiidioma.
      `presentaciones/SP7-Base-de-datos-y-pago.pptx` (17 diapositivas, con notas), generado con
      `codigo/sp7-presentacion.js` (11/12/2026). Informe: `SP7-BaseDatos.tex`.
- [x] Capa de lógica y de datos del cliente programada (11/12/2026).
- [ ] Publicado en el portafolio como máximo **7 días después** de cada sesión.

### Resultados de aprendizaje comprobables (SP6 y SP7)

- [x] Aportar e investigar nuevas fuentes de información (bibliografía en cada informe).
      SP6, apartado 14; SP7, apartado 11.
- [x] Identificar y justificar los puntos fuertes y débiles de la solución.
      SP6, apartado 13; SP7, apartado 10.

## EVALUACIÓN FINAL (hoja de evaluación del profesor, recibida el 30/11/2026)

Hoja del profesor: solo se rellena la columna «Evaluación» (1 a 10); los puntos se calculan solos.
Total 70 %. En «Programación de valor añadido» se valoran **solo 5 de las 8 tareas**.

| Peso | Criterio |
|-----:|----------|
| 0 % | Se ha utilizado el método MVC para estructurar el código |
| 5 % | Filtros de la información de entrada en los formularios, con mensajes de error orientativos para la corrección |
| 10 % | El administrador puede hacer todas las operaciones típicas de alta, modificación, borrado o listado de elementos bajo diferentes criterios |
| 5 % | Al menos 5 elementos de seguridad (de la lista que se elaboró en clase) en la codificación o en la explotación de la web |
| 5 % | *Valor añadido:* página accesible según el estándar WAI |
| 5 % | *Valor añadido:* criterios RESPONSIVE, navegable desde distintos dispositivos |
| 5 % | *Valor añadido:* crear un PDF a partir de la base de datos (p. ej. factura) y enviarlo por correo al cliente |
| 5 % | *Valor añadido:* proceso de pago del carrito y anotación de la venta en las tablas de la base de datos |
| 5 % | *Valor añadido:* reserva de una cita para alguno de los servicios de la web |
| 5 % | *Valor añadido:* web multi-idioma |
| 5 % | *Valor añadido:* Cookies y Política de Privacidad para todos los datos personales |
| 5 % | *Valor añadido:* alguna solución con AJAX y XML/JSON |
| 10 % | Evaluación del cliente |

**Las 5 tareas de valor añadido elegidas** (interpretación de la hoja recibida, que trae 10 en estas
y 0 en WAI, PDF y cita; **pendiente de que el grupo lo confirme**): responsive, pago del carrito,
multi-idioma, cookies y política de privacidad, y AJAX con JSON.

Estado según el repositorio (actualizado el 11/12/2026):

- [ ] MVC (0 %): no puntúa. La web separa datos (`php/catalogo.php`, `php/cesta.php`…), lógica y
      páginas, pero no es MVC estricto. No hace falta cambiarlo.
- [x] Filtros con mensajes orientativos: todos los formularios, en el navegador (`js/validacion.js`)
      y en el servidor (`php/validacion.php`), con el motivo y un ejemplo. SP5, apartado 5.
- [x] **Administrador: alta, modificación, borrado y listados con criterios** (11/12/2026): altas
      de cada colección, «Editar o eliminar…» en el menú lateral (borrado con confirmación; los
      pedidos solo cambian de estado), listados con filtros y buscador, todo contra la base de datos.
- [ ] **5 elementos de seguridad de la lista de clase.** Hechos al menos 8 (SP5, apartado 7):
      consultas preparadas (PDO), escapado contra XSS, token CSRF, contraseñas con bcrypt, cookie de
      sesión HttpOnly/SameSite, identificador nuevo al entrar, límite de intentos, mismo mensaje de
      error, permisos por rol y cierre por inactividad. Revisión de seguridad del 30/11/2026
      (`INFORME-SEGURIDAD.md`): 10 fallos arreglados y añadidos CSP con nonce, protección contra
      marcos, límite de intentos por IP y usuario en la base de datos, campo trampa contra robots,
      sesión estricta y `.htaccess`. Tercera ronda (prueba de intrusión con Claude-Red, SP5
      apartado 7.1): 6 fallos más arreglados (carreras, bloqueo de cuentas ajenas, enumeración por
      tiempo, `volver[]`, cabecera `Host`). **Falta cotejarlos con la lista de clase**,
      que no está en el proyecto.
- [x] *Responsive*: escritorio y móvil (SP5, apartado 4.5); comprobado a 1280 y 360 px.
- [x] *Pago del carrito y anotación de la venta* (11/12/2026): pasarela simulada y venta anotada
      en `datos`, `pedidos`, `datos_items`, `alquileres` y `pagos` en una transacción.
- [x] *Multi-idioma*: base de datos multiidioma y selector ES/EN (30/11/2026).
- [x] *Cookies y Política de Privacidad*: aviso de cookies con elección, «Configurar cookies» en el
      pie, política de privacidad y de cookies en `legal.php` (datos que se piden, para qué,
      plazos y derechos). Cookies reales: sesión e idioma. Datos de la empresa aún de relleno.
- [x] *AJAX y XML/JSON* (11/12/2026): en «Editar…», «Responder» y «Cambiar estado» del panel, la
      lista y el registro elegido se piden con `fetch` a `admin/api.php`, que responde en JSON.
- [ ] Evaluación del cliente (10 %): pendiente.
