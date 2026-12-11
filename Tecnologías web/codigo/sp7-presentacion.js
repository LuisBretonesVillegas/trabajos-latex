/* =====================================================================
   Hermagas SL: presentación del SP7 (PowerPoint)
   Genera el PowerPoint que pide el enunciado del SP7:
     presentaciones/SP7-Base-de-datos-y-pago.pptx
   Contenido (entregable del enunciado): bases de datos disponibles y su
   comparación; protocolo del carrito y del pago, con los medios de pago;
   estructura de la base de datos para una web multiidioma. Además, la
   sesión con la base de datos, la reordenación sin consultarla y los
   puntos fuertes y débiles. Los datos son los del informe
   SP7-BaseDatos.tex (11/12/2026): si cambian allí, se cambian aquí y se
   vuelve a generar.

   Cómo se genera (desde la carpeta «Tecnologías web»):
       npm install pptxgenjs@3.12.0      (una vez, en cualquier carpeta)
       node codigo/sp7-presentacion.js
   Si pptxgenjs se instaló en otra carpeta, se le dice a Node dónde está
   con la variable NODE_PATH (la carpeta node_modules de esa instalación).

   El diseño (colores, diapositivas maestras y piezas) es el mismo que el
   de codigo/sp6-presentaciones.js, copiado aquí para que cada generador
   funcione solo. Las notas del orador van en cada diapositiva: cualquiera
   del grupo puede presentar.
   ===================================================================== */

'use strict';

const path = require('path');
const pptxgen = require('pptxgenjs');

/* Colores de la marca (css/base.css) */
const MARINO = '0B2545';
const MARINO_CLARO = '173A6B';
const NARANJA = 'F0801E';
const NARANJA_TEXTO = 'B9530A';
const VERDE = '1E8A3F';
const ROJO = 'B42318';
const TEXTO_SUAVE = '4A5A73';
const BORDE = 'C9D1DD';
const FONDO_SUAVE = 'F4F6FA';
const AZUL_SUAVE = 'E3EAF5';
const SOBRE_MARINO = 'D5DCEB';
const BLANCO = 'FFFFFF';

const FUENTE_TITULOS = 'Arial';
const FUENTE_TEXTO = 'Calibri';
const FUENTE_CODIGO = 'Consolas';

const SALIDA = path.join(__dirname, '..', 'presentaciones');
const PIE = 'Hermagas SL  |  SP7  |  Tecnologías Web, Grupo 12';

/* ---------- Diapositivas maestras ---------- */

function prepararPresentacion(titulo) {
  const pres = new pptxgen();
  pres.layout = 'LAYOUT_WIDE';              // 13,33 x 7,5 pulgadas
  pres.title = titulo;
  pres.author = 'Grupo 12: Luis Bretones Villegas, Natalia Egea Meseguer y Pablo Pastor Salmerón';
  pres.subject = 'Tecnologías Web, Subproblema 7';
  pres.theme = { headFontFace: FUENTE_TITULOS, bodyFontFace: FUENTE_TEXTO };

  pres.defineSlideMaster({
    title: 'PORTADA',
    background: { color: MARINO },
    objects: [
      { roundRect: { x: 0.8, y: 1.55, w: 1.1, h: 0.5, fill: { color: NARANJA }, rectRadius: 0.08 } },
      { text: { text: 'SP7', options: { x: 0.8, y: 1.55, w: 1.1, h: 0.5, align: 'center', valign: 'middle', fontFace: FUENTE_TITULOS, fontSize: 18, bold: true, color: MARINO, margin: 0 } } },
      { placeholder: { options: { name: 'titulo', type: 'title', x: 0.8, y: 2.3, w: 11.7, h: 1.9, fontFace: FUENTE_TITULOS, fontSize: 44, bold: true, color: BLANCO, align: 'left', valign: 'top', margin: 0 }, text: '' } },
      { placeholder: { options: { name: 'subtitulo', type: 'body', x: 0.8, y: 4.3, w: 11.7, h: 1.0, fontFace: FUENTE_TEXTO, fontSize: 22, color: SOBRE_MARINO, align: 'left', valign: 'top', margin: 0 }, text: '' } },
      { text: { text: 'Tecnologías Web  |  Grupo 12  |  Universidad de Almería', options: { x: 0.8, y: 6.4, w: 11.7, h: 0.4, fontFace: FUENTE_TEXTO, fontSize: 14, color: SOBRE_MARINO, margin: 0 } } },
    ],
  });

  pres.defineSlideMaster({
    title: 'CONTENIDO',
    background: { color: BLANCO },
    margin: [0.5, 0.6, 0.7, 0.6],
    objects: [
      { placeholder: { options: { name: 'titulo', type: 'title', x: 0.6, y: 0.35, w: 12.1, h: 0.9, fontFace: FUENTE_TITULOS, fontSize: 30, bold: true, color: MARINO, align: 'left', valign: 'middle', margin: 0 }, text: '' } },
      { text: { text: PIE, options: { x: 0.6, y: 6.95, w: 9, h: 0.3, fontFace: FUENTE_TEXTO, fontSize: 10, color: TEXTO_SUAVE, margin: 0 } } },
    ],
    slideNumber: { x: 12.2, y: 6.95, w: 0.5, h: 0.3, fontFace: FUENTE_TEXTO, fontSize: 10, color: TEXTO_SUAVE, align: 'right' },
  });

  pres.defineSlideMaster({
    title: 'CIERRE',
    background: { color: MARINO },
    objects: [
      { placeholder: { options: { name: 'titulo', type: 'title', x: 0.8, y: 0.6, w: 11.7, h: 1.0, fontFace: FUENTE_TITULOS, fontSize: 36, bold: true, color: BLANCO, align: 'left', valign: 'middle', margin: 0 }, text: '' } },
    ],
    slideNumber: { x: 12.2, y: 6.95, w: 0.5, h: 0.3, fontFace: FUENTE_TEXTO, fontSize: 10, color: SOBRE_MARINO, align: 'right' },
  });

  return pres;
}

/* ---------- Piezas que se repiten ---------- */

function tarjeta(slide, x, y, w, h, nombre, color = FONDO_SUAVE) {
  slide.addShape('roundRect', { x, y, w, h, fill: { color }, line: { color: BORDE, width: 0.75 }, rectRadius: 0.08, objectName: nombre });
}

function circulo(slide, x, y, texto, diametro = 0.55, fondo = NARANJA, letra = MARINO) {
  slide.addShape('ellipse', { x, y, w: diametro, h: diametro, fill: { color: fondo }, line: { color: fondo }, objectName: `circulo ${texto}` });
  slide.addText(texto, { x, y, w: diametro, h: diametro, align: 'center', valign: 'middle', fontFace: FUENTE_TITULOS, fontSize: diametro > 0.5 ? 18 : 14, bold: true, color: letra, margin: 0, isTextBox: true });
}

function bloque(slide, x, y, w, h, titulo, texto, tamano = 15, colorTitulo = MARINO, colorTexto = TEXTO_SUAVE) {
  slide.addText([
    { text: titulo, options: { bold: true, color: colorTitulo, fontSize: tamano + 2, breakLine: true } },
    { text: texto, options: { color: colorTexto, fontSize: tamano } },
  ], { x, y, w, h, valign: 'top', fontFace: FUENTE_TEXTO, margin: 0, paraSpaceAfter: 4, isTextBox: true });
}

function conclusion(slide, texto, y = 6.15) {
  slide.addShape('roundRect', { x: 0.6, y, w: 12.1, h: 0.6, fill: { color: AZUL_SUAVE }, line: { color: AZUL_SUAVE }, rectRadius: 0.08, objectName: 'conclusión' });
  slide.addText(texto, { x: 0.85, y, w: 11.6, h: 0.6, valign: 'middle', fontFace: FUENTE_TEXTO, fontSize: 15, bold: true, color: MARINO, margin: 0, isTextBox: true });
}

function tabla(slide, x, y, w, cabecera, filas, anchos, tamano = 13, altoFila = null, resaltar = -1) {
  const celdasCabecera = cabecera.map((texto) => ({ text: texto, options: { bold: true, color: BLANCO, fill: { color: MARINO } } }));
  const celdas = filas.map((fila, i) => fila.map((texto, j) => ({
    text: texto,
    options: { color: MARINO, bold: j === 0, fill: { color: i === resaltar ? AZUL_SUAVE : (i % 2 ? FONDO_SUAVE : BLANCO) } },
  })));
  slide.addTable([celdasCabecera, ...celdas], {
    x, y, w, colW: anchos, fontFace: FUENTE_TEXTO, fontSize: tamano, valign: 'middle',
    ...(altoFila ? { rowH: altoFila } : {}),
    border: { type: 'solid', pt: 0.75, color: BORDE }, margin: [0.05, 0.1, 0.05, 0.1], autoPage: false,
  });
}

/* Caja de código con letra de ancho fijo */
function codigo(slide, x, y, w, h, texto, tamano = 13) {
  slide.addShape('roundRect', { x, y, w, h, fill: { color: MARINO }, line: { color: MARINO }, rectRadius: 0.06, objectName: 'código' });
  slide.addText(texto, { x: x + 0.2, y: y + 0.1, w: w - 0.4, h: h - 0.2, valign: 'middle', fontFace: FUENTE_CODIGO, fontSize: tamano, color: BLANCO, margin: 0, isTextBox: true });
}

/* Pasos numerados en vertical */
function pasos(slide, x, y, w, alto, lista, tamano = 15) {
  lista.forEach(([titulo, texto], i) => {
    const yy = y + i * alto;
    circulo(slide, x, yy + 0.05, String(i + 1), 0.5);
    bloque(slide, x + 0.7, yy, w - 0.7, alto - 0.05, titulo, texto, tamano);
  });
}

const GRAFICO = {
  catAxisLabelColor: MARINO, valAxisLabelColor: TEXTO_SUAVE,
  catAxisLabelFontFace: '+mn-lt', valAxisLabelFontFace: '+mn-lt', dataLabelFontFace: '+mn-lt',
  titleFontFace: '+mj-lt', legendFontFace: '+mn-lt',
  catAxisLabelFontSize: 14, valAxisLabelFontSize: 12, dataLabelFontSize: 13,
  dataLabelColor: MARINO, titleColor: MARINO, titleFontSize: 16,
  valGridLine: { color: 'E3E7EE', size: 0.5 }, catGridLine: { style: 'none' },
};

/* =====================================================================
   PRESENTACIÓN
   ===================================================================== */

function presentacion() {
  const pres = prepararPresentacion('SP7: base de datos, carrito y pago');

  /* 1. Portada */
  pres.addSection({ title: 'Portada' });
  let s = pres.addSlide({ masterName: 'PORTADA', sectionTitle: 'Portada' });
  s.addText('Base de datos, carrito y pago', { placeholder: 'titulo' });
  s.addText('La capa de lógica y la capa de datos de la web de Hermagas SL', { placeholder: 'subtitulo' });
  s.addNotes('Presentamos el SP7: con qué base de datos funciona la web de Hermagas, cómo está organizada, cómo funcionan la cesta y el pago con tarjeta y qué hace hoy la web con la base de datos. El detalle está en el informe SP7-BaseDatos.');

  /* 2. Qué pide el SP7 */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Portada' });
  s.addText('Lo que tenía que conseguir la web', { placeholder: 'titulo' });
  const objetivos = [
    ['Usuarios y perfiles', 'Guardar a los que se registran y distinguir Visitante, Cliente y Administrador al entrar.'],
    ['Alta de productos', 'Máquinas, servicios y trabajos, con sus fotos, desde el panel.'],
    ['Editar y volver a guardar', 'Recuperar un registro, cambiarlo y guardarlo (y borrarlo).'],
    ['Listados', 'Catálogo, clientes, presupuestos, pedidos y alquileres, con filtros.'],
    ['Carrito y pago', 'Cesta, compra y pago con tarjeta, con la venta anotada en la base de datos.'],
    ['Varios idiomas', 'Base de datos preparada para español, inglés y los que vengan.'],
  ];
  objetivos.forEach(([titulo, texto], i) => {
    const x = 0.6 + (i % 3) * 4.1;
    const y = 1.45 + Math.floor(i / 3) * 2.2;
    tarjeta(s, x, y, 3.8, 1.95, `objetivo ${titulo}`);
    circulo(s, x + 0.2, y + 0.2, '✓', 0.45, VERDE, BLANCO);
    bloque(s, x + 0.8, y + 0.2, 2.85, 1.65, titulo, texto, 14);
  });
  conclusion(s, 'Hoy toda la web funciona contra la base de datos: parte pública, compra, área del cliente y panel.', 6.05);
  s.addNotes('Son los objetivos del enunciado. Todos están hechos y probados contra el servidor de desarrollo (XAMPP) el 11 de diciembre de 2026.');

  /* 3. Bases de datos disponibles */
  pres.addSection({ title: 'Bases de datos' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Bases de datos' });
  s.addText('Bases de datos que se pueden usar en una web', { placeholder: 'titulo' });
  tabla(s, 0.6, 1.4, 12.1, ['Sistema', 'Tipo y licencia', 'Lo que la distingue', 'Para Hermagas'], [
    ['MySQL', 'Relacional; libre (GPL) y de pago', 'La más usada con PHP', 'Valdría igual que MariaDB'],
    ['MariaDB', 'Relacional; libre (GPL)', 'Continuación de MySQL, de sus creadores', 'Elegida: viene en XAMPP y en Ubuntu'],
    ['PostgreSQL', 'Relacional; libre', 'La más completa en SQL estándar', 'Menos habitual en hostings baratos'],
    ['SQLite', 'Relacional en un fichero', 'Sin servidor; una escritura a la vez', 'Corta con varios comprando a la vez'],
    ['SQL Server', 'Relacional; de pago (Express gratis)', 'Integrada con Windows y .NET', 'Poco habitual con PHP'],
    ['Oracle', 'Relacional; de pago (Free con límites)', 'Grandes empresas', 'Desproporcionada'],
    ['MongoDB', 'NoSQL de documentos; SSPL', 'Esquema flexible (JSON)', 'Nuestros datos son relaciones'],
  ], [1.7, 3.2, 3.5, 3.7], 14, 0.55, 1);
  s.addNotes('La fila resaltada es la nuestra. La pregunta clave era la compatibilidad: que funcione con PHP, en nuestro XAMPP y en el hosting. MySQL y MariaDB son intercambiables para nuestra web.');

  /* 4. Popularidad */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Bases de datos' });
  s.addText('Las relacionales siguen mandando', { placeholder: 'titulo' });
  s.addChart(pres.charts.BAR, [{
    name: 'Puntos DB-Engines',
    labels: ['Oracle', 'MySQL', 'SQL Server', 'PostgreSQL', 'SQLite', 'MariaDB'],
    values: [1132, 846, 698, 687, 94, 80],
  }], {
    ...GRAFICO, x: 0.6, y: 1.4, w: 7.6, h: 4.6, barDir: 'bar', catAxisOrientation: 'maxMin',
    chartColors: [NARANJA], showValue: true, dataLabelPosition: 'outEnd', dataLabelFormatCode: '0',
    valAxisHidden: true, valAxisMaxVal: 1300, showLegend: false,
    showTitle: true, title: 'Ranking DB-Engines, julio de 2026 (puntos)', barGapWidthPct: 60,
  });
  tarjeta(s, 8.6, 1.5, 4.1, 4.4, 'lectura del gráfico');
  bloque(s, 8.85, 1.7, 3.6, 4.1, 'Cómo leerlo',
    'DB-Engines mide cuánto se habla de cada sistema, cuánto se busca y cuántas ofertas de empleo lo piden.\n\nLos cuatro primeros no han cambiado en todo 2026.\n\nMariaDB sale baja porque se la nombra menos, pero muchos hostings «con MySQL» tienen MariaDB.', 15);
  conclusion(s, 'MySQL y MariaDB: la pareja más extendida en webs con PHP.');
  s.addNotes('Cifras de julio de 2026 (DB-Engines, recogidas por HelloGitHub). Es popularidad, no cuota de uso real.');

  /* 5. Elección */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Bases de datos' });
  s.addText('Hermagas: MariaDB', { placeholder: 'titulo' });
  pasos(s, 0.6, 1.45, 7.4, 1.15, [
    ['Compatible', 'PHP la usa con PDO; viene en XAMPP (10.4) y en el servidor de Oracle Cloud (10.11).'],
    ['Relacional', 'Pedidos, artículos, pagos y alquileres están relacionados: claves ajenas y reglas CHECK.'],
    ['Con transacciones', 'Un pedido se guarda entero o no se guarda nada.'],
    ['Libre y gratuita', 'Y con el SQL que hemos estudiado.'],
  ]);
  tarjeta(s, 8.4, 1.45, 4.3, 3.6, 'la base de datos vigila', AZUL_SUAVE);
  bloque(s, 8.65, 1.65, 3.8, 3.3, 'Reglas que vigila la base de datos',
    'Un artículo es máquina o servicio, nunca los dos.\nNingún importe negativo.\nUn presupuesto solo da un pedido.\nNo se borra una máquina que está en un pedido.', 15);
  s.addNotes('Lo importante: las reglas del negocio no dependen solo de que el programa no tenga fallos; la propia base de datos rechaza lo incoherente.');

  /* 6. Estructura */
  pres.addSection({ title: 'Estructura' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Estructura' });
  s.addText('25 tablas, en ocho bloques', { placeholder: 'titulo' });
  const bloques = [
    ['Usuarios', 'usuarios, clientes, administradores, intentos_acceso'],
    ['Máquinas', 'modelos, máquinas, textos, características, fotos'],
    ['Servicios', 'servicios, textos, tarifas'],
    ['Trabajos', 'trabajos, textos, fotos'],
    ['Presupuestos y pedidos', 'datos, datos_items, presupuestos, mensajes, pedidos'],
    ['Pago y alquiler', 'pagos, alquileres'],
    ['Idiomas', 'idiomas'],
    ['Contacto', 'mensajes_contacto'],
  ];
  bloques.forEach(([titulo, texto], i) => {
    const x = 0.6 + (i % 4) * 3.08;
    const y = 1.45 + Math.floor(i / 4) * 2.05;
    tarjeta(s, x, y, 2.85, 1.85, `bloque ${titulo}`, i === 4 ? AZUL_SUAVE : FONDO_SUAVE);
    bloque(s, x + 0.2, y + 0.15, 2.45, 1.6, titulo, texto, 13);
  });
  conclusion(s, 'Presupuesto o pedido: una fila en «datos»; sus artículos, con el precio del momento, en «datos_items».', 5.75);
  s.addNotes('Partimos de 15 tablas del grupo y añadimos lo que la web ya enseñaba y el SQL no recogía: textos en inglés, tarifas, la conversación de cada presupuesto, los intentos de pago y el contacto. El precio se copia al pedido para que cambiar una tarifa no cambie pedidos antiguos.');

  /* 7. Multiidioma */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Estructura' });
  s.addText('Web en varios idiomas: una tabla de textos por tabla', { placeholder: 'titulo' });
  const cajas = [
    [0.6, 'maquinas', 'id, precio_venta,\nprecio_alquiler_dia,\nestado, fotos...', 'Lo que no depende del idioma'],
    [4.7, 'maquina_textos', 'maquina_id, idioma,\nnombre, descripcion', 'Una fila por máquina e idioma'],
    [8.8, 'idiomas', 'codigo (es, en...),\nnombre, activo', 'Un idioma nuevo son filas'],
  ];
  cajas.forEach(([x, nombre, campos, nota]) => {
    tarjeta(s, x, 1.5, 3.9, 2.2, `tabla ${nombre}`);
    s.addText([
      { text: nombre, options: { bold: true, fontSize: 18, color: MARINO, fontFace: FUENTE_CODIGO, breakLine: true } },
      { text: campos, options: { fontSize: 13, color: TEXTO_SUAVE, fontFace: FUENTE_CODIGO, breakLine: true } },
      { text: nota, options: { fontSize: 14, color: NARANJA_TEXTO, bold: true } },
    ], { x: x + 0.2, y: 1.6, w: 3.5, h: 2.0, valign: 'top', fontFace: FUENTE_TEXTO, margin: 0, paraSpaceAfter: 4, isTextBox: true });
  });
  s.addShape('rightArrow', { x: 4.52, y: 2.4, w: 0.16, h: 0.3, fill: { color: NARANJA }, line: { color: NARANJA }, objectName: 'flecha 1' });
  s.addShape('rightArrow', { x: 8.62, y: 2.4, w: 0.16, h: 0.3, fill: { color: NARANJA }, line: { color: NARANJA }, objectName: 'flecha 2' });
  codigo(s, 0.6, 3.95, 7.6, 1.9,
    "SELECT COALESCE(t.nombre, es.nombre) AS nombre\n  FROM maquinas m\n  JOIN maquina_textos es ON ... AND es.idioma = 'es'\n  LEFT JOIN maquina_textos t ON ... AND t.idioma = ?", 13);
  tarjeta(s, 8.5, 3.95, 4.2, 1.9, 'si falta la traducción', AZUL_SUAVE);
  bloque(s, 8.7, 4.05, 3.8, 1.7, 'Si falta la traducción', 'Sale el español: se puede publicar una máquina antes de traducirla.', 15);
  conclusion(s, 'Añadir el francés no cambia ninguna tabla. Menús y botones van en un diccionario de PHP, no aquí.');
  s.addNotes('Comparamos tres diseños: una columna por idioma (hay que cambiar tablas por cada idioma), una tabla de traducciones para todo (consultas difíciles) y una tabla de textos por tabla, que es la nuestra. COALESCE se queda con el primer valor que no está vacío.');

  /* 8. Sesión con la base de datos */
  pres.addSection({ title: 'Acceso a datos' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Acceso a datos' });
  s.addText('PHP habla con la base de datos con PDO', { placeholder: 'titulo' });
  codigo(s, 0.6, 1.45, 7.0, 2.3,
    "$pdo = new PDO('mysql:host=...;dbname=hermagas;\n               charset=utf8mb4', $usuario, $clave);\n\nconsultar('SELECT * FROM maquinas WHERE id = ?',\n          [$id]);", 14);
  const claves = [
    ['Una conexión por petición', 'Se abre la primera vez que hace falta y se reutiliza. Los datos de conexión, fuera del código.'],
    ['Consultas preparadas', 'La orden y los datos viajan por separado: un dato nunca se ejecuta como orden (inyección SQL).'],
    ['Transacciones', 'Venta, alta de cliente y ficha de máquina: todo o nada.'],
  ];
  claves.forEach(([titulo, texto], i) => {
    tarjeta(s, 7.9, 1.45 + i * 1.45, 4.8, 1.3, `clave ${titulo}`);
    bloque(s, 8.1, 1.55 + i * 1.45, 4.4, 1.15, titulo, texto, 13);
  });
  tarjeta(s, 0.6, 4.0, 7.0, 1.85, 'sesión del usuario', AZUL_SUAVE);
  bloque(s, 0.8, 4.1, 6.6, 1.7, 'Y la sesión del usuario es otra cosa',
    '$_SESSION recuerda entre páginas quién ha entrado, su rol, su idioma y su cesta. La conexión a la base de datos dura una petición; la sesión, hasta salir o 2 horas sin actividad.', 14);
  s.addNotes('PDO es la forma estándar de PHP de hablar con cualquier base de datos; si cambiáramos a PostgreSQL, el código casi no cambiaría. Ninguna consulta de la web pega un dato del usuario dentro del SQL.');

  /* 9. Carrito */
  pres.addSection({ title: 'Carrito' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Carrito' });
  s.addText('La cesta guarda lo elegido, nunca el precio', { placeholder: 'titulo' });
  pasos(s, 0.6, 1.45, 7.4, 1.1, [
    ['Añadir', 'Se comprueba token, que esté publicado, la opción y las fechas. Se apunta en la sesión.'],
    ['Ver la cesta', 'El precio se calcula cada vez con la base de datos.'],
    ['Solicitar presupuesto', 'Con cuenta: datos + presupuestos + datos_items, en una transacción.'],
    ['Comprar', 'Entrega, Datos y Pago. Sin cuenta. Solo si todo tiene precio.'],
  ], 14);
  tarjeta(s, 8.4, 1.45, 4.3, 4.3, 'por qué en la sesión', AZUL_SUAVE);
  bloque(s, 8.65, 1.65, 3.8, 4.0, 'Por qué así',
    'En la sesión: se llena sin cuenta y no deja cestas abandonadas en la base de datos.\n\nSin precio: nadie puede cambiarlo desde el navegador, y si Hermagas cambia una tarifa la cesta ya la enseña.\n\n«Máquina 7, alquiler, del 15 al 19».', 14);
  conclusion(s, 'Con una línea «a consultar» (transporte, reparación) solo se puede pedir presupuesto.', 6.05);
  s.addNotes('Ejemplo de lo que se guarda: máquina 7, alquiler, del 15 al 19 de diciembre. El importe lo calcula el servidor con los precios de la base de datos.');

  /* 10. Medios de pago */
  pres.addSection({ title: 'Pago' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Pago' });
  s.addText('Medios de pago de una tienda en España', { placeholder: 'titulo' });
  tabla(s, 0.6, 1.4, 12.1, ['Medio', 'Cómo se integra', 'Para Hermagas'], [
    ['Tarjeta', 'TPV virtual del banco; casi todos usan Redsys', 'Imprescindible: es la que programamos'],
    ['Bizum', 'Por el mismo TPV de Redsys, si el banco lo activa', 'Muy conocido; para alquileres cortos'],
    ['PayPal', 'Botón de PayPal; paga con su cuenta', 'Comisión más alta; clientes de fuera'],
    ['Transferencia', 'Pedido pendiente hasta que llega el dinero', 'Habitual entre empresas, importes altos'],
    ['Financiación', 'Pago aplazado o renting con una financiera', 'Máquinas caras; fuera de esta web'],
  ], [2.0, 5.0, 5.1], 15, 0.6, 0);
  conclusion(s, 'Banco de España (nov. 2025): Bizum ya es el medio habitual entre particulares para el 37 %.', 5.6);
  s.addNotes('El enunciado pide al menos tarjeta. Bizum y transferencia serían los siguientes para Hermagas, porque sus clientes son empresas y particulares de la zona.');

  /* 11. Redsys real */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Pago' });
  s.addText('Cómo funciona una pasarela real: Redsys', { placeholder: 'titulo' });
  pasos(s, 0.6, 1.45, 7.6, 0.95, [
    ['La tienda prepara el formulario', 'Ds_MerchantParameters (JSON en Base64) y su firma HMAC-SHA256.'],
    ['El navegador va a Redsys', 'Redsys comprueba la firma: el importe no se ha tocado.'],
    ['El cliente paga en Redsys', 'La tarjeta nunca pasa por la tienda. Su banco la confirma (3-D Secure).'],
    ['Aviso de servidor a servidor', 'Resultado firmado: es el que da el pedido por pagado.'],
    ['El navegador vuelve', 'A la página de «correcto» o de «error» de la tienda.'],
  ], 14);
  codigo(s, 8.5, 1.45, 4.2, 2.5,
    'Ds_SignatureVersion:\n  HMAC_SHA256_V1\nDs_MerchantParameters:\n  eyJEU19NRVJDSEFOVF9...\nDs_Signature:\n  Kc8e9Uq...', 13);
  tarjeta(s, 8.5, 4.15, 4.2, 1.7, 'clave secreta', AZUL_SUAVE);
  bloque(s, 8.7, 4.25, 3.8, 1.5, 'La clave secreta', 'La da el banco al comercio. Sin ella no se puede firmar: nadie puede falsear un pago.', 14);
  s.addNotes('Es el protocolo de redirección de Redsys, el que usan la mayoría de bancos españoles. Los valores del recuadro son de ejemplo.');

  /* 12. Nuestra pasarela */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Pago' });
  s.addText('Nuestra pasarela simulada sigue el mismo protocolo', { placeholder: 'titulo' });
  const actores = [['Navegador', 0.6], ['Tienda (PHP)', 4.75], ['Pasarela', 8.9]];
  actores.forEach(([nombre, x]) => {
    s.addShape('roundRect', { x, y: 1.4, w: 3.8, h: 0.5, fill: { color: MARINO }, line: { color: MARINO }, rectRadius: 0.06, objectName: `actor ${nombre}` });
    s.addText(nombre, { x, y: 1.4, w: 3.8, h: 0.5, align: 'center', valign: 'middle', fontFace: FUENTE_TITULOS, fontSize: 15, bold: true, color: BLANCO, margin: 0, isTextBox: true });
    s.addShape('line', { x: x + 1.9, y: 1.9, w: 0, h: 3.65, line: { color: BORDE, width: 1, dashType: 'dash' }, objectName: `línea ${nombre}` });
  });
  const mensajes = [
    [2.5, 6.65, 'Datos de entrega y facturación'],
    [6.65, 2.5, 'Importe calculado en el servidor y referencia'],
    [2.5, 10.8, 'Va a la pasarela; escribe la tarjeta'],
    [10.8, 2.5, 'Resultado + 4 últimas cifras + firma HMAC'],
    [2.5, 6.65, 'Entrega la respuesta'],
  ];
  mensajes.forEach(([desde, hasta, texto], i) => {
    const y = 2.3 + i * 0.68;
    const izquierda = Math.min(desde, hasta);
    s.addShape('line', { x: izquierda, y, w: Math.abs(hasta - desde), h: 0, line: { color: NARANJA, width: 2, ...(hasta > desde ? { endArrowType: 'triangle' } : { beginArrowType: 'triangle' }) }, objectName: `mensaje ${i + 1}` });
    s.addText(`${i + 1}. ${texto}`, { x: izquierda + 0.3, y: y - 0.36, w: Math.abs(hasta - desde) - 0.6, h: 0.3, align: 'center', fill: { color: BLANCO }, fontFace: FUENTE_TEXTO, fontSize: 13, color: MARINO, margin: 0, isTextBox: true });
  });
  conclusion(s, '6. Firma y referencia correctas: pedido, artículos, alquileres y pago, en una transacción.', 5.75);
  s.addText('Tarjetas de prueba: 4548 8120 4940 0004 (se acepta) y 4000 0000 0000 0002 (se deniega).', { x: 0.6, y: 6.45, w: 12.1, h: 0.35, fontFace: FUENTE_TEXTO, fontSize: 13, color: TEXTO_SUAVE, margin: 0, isTextBox: true });
  s.addNotes('Seguridad: el importe lo pone el servidor; la pasarela comprueba Luhn y caducidad; la respuesta va firmada con una clave que solo conocen tienda y pasarela, así que cambiar «denegado» por «aceptado» en la dirección no sirve; la referencia se borra al usarla, así que recargar no crea otro pedido; de la tarjeta solo guardamos las cuatro últimas cifras.');

  /* 13. Anotación de la venta */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Pago' });
  s.addText('La venta se anota en una sola transacción', { placeholder: 'titulo' });
  const tablasVenta = [
    ['datos + pedidos', 'Pedido pagado: importe, entrega, NIF o CIF, facturación, referencia y fecha del pago.'],
    ['datos_items', 'Los artículos con su precio: de la cesta o copiados del presupuesto aceptado.'],
    ['alquileres', 'Una fila «reservado» por cada máquina alquilada, para el seguimiento.'],
    ['pagos', 'Aceptado, importe, referencia y las 4 últimas cifras. Si se deniega, solo esta fila.'],
  ];
  tablasVenta.forEach(([nombre, texto], i) => {
    const x = 0.6 + (i % 2) * 6.15;
    const y = 1.45 + Math.floor(i / 2) * 2.0;
    tarjeta(s, x, y, 5.95, 1.8, `tabla ${nombre}`);
    circulo(s, x + 0.2, y + 0.2, String(i + 1));
    s.addText([
      { text: nombre, options: { bold: true, fontSize: 17, color: MARINO, fontFace: FUENTE_CODIGO, breakLine: true } },
      { text: texto, options: { fontSize: 14, color: TEXTO_SUAVE } },
    ], { x: x + 0.95, y: y + 0.15, w: 4.8, h: 1.55, valign: 'top', fontFace: FUENTE_TEXTO, margin: 0, paraSpaceAfter: 4, isTextBox: true });
  });
  conclusion(s, 'Si algo falla a mitad, no se guarda nada: nunca queda un pago sin pedido ni un pedido sin artículos.', 5.65);
  s.addNotes('Función registrar_venta() de php/compra.php. Después se vacía la cesta y el cliente ve su pedido en «Mis pedidos», con los pasos del seguimiento.');

  /* 14. Reordenar sin consultar */
  pres.addSection({ title: 'Capa lógica' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Capa lógica' });
  s.addText('El catálogo se ordena sin volver a la base de datos', { placeholder: 'titulo' });
  pasos(s, 0.6, 1.45, 6.0, 1.2, [
    ['Llega la lista entera', 'PHP escribe todas las máquinas publicadas en js/maquinas.php.'],
    ['El navegador filtra', 'Venta o alquiler, tipo, nueva o de segunda mano y texto buscado.'],
    ['El navegador ordena', 'Más recientes, precio (menor o mayor) y nombre, con Array.sort().'],
  ]);
  codigo(s, 6.9, 1.45, 5.8, 2.6,
    "const criterios = {\n  recientes: ...,\n  'precio-menor': porPrecio(1),\n  'precio-mayor': porPrecio(-1),\n  nombre: ...\n};\nresultado.sort(criterios[orden]);", 14);
  tarjeta(s, 6.9, 4.25, 5.8, 1.6, 'límite', AZUL_SUAVE);
  bloque(s, 7.1, 4.35, 5.4, 1.4, 'Cuándo deja de valer', 'Con decenas de máquinas es inmediato. Con miles habría que paginar y ordenar en la base de datos.', 14);
  conclusion(s, 'El cambio de orden es instantáneo: no hay petición al servidor.');
  s.addNotes('Lo pide el enunciado: reordenar una lista por varios criterios sin consultar la base de datos. Las máquinas «a consultar» van siempre al final al ordenar por precio.');

  /* 15. Panel y AJAX */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Capa lógica' });
  s.addText('El Administrador: alta, edición, borrado y listados', { placeholder: 'titulo' });
  pasos(s, 0.6, 1.45, 6.6, 1.1, [
    ['Alta', 'Máquinas con fotos, servicios, trabajos, clientes y alquileres.'],
    ['Editar', 'Se elige el registro y el formulario se rellena por AJAX.'],
    ['Borrar', 'Con casilla de confirmación; si está en un pedido, se avisa.'],
    ['Listados', 'Con filtros y buscador. Presupuestos: responder y cerrar.'],
  ], 14);
  codigo(s, 7.5, 1.45, 5.2, 2.3,
    "fetch('api.php?coleccion=maquinas&id=7')\n  .then(r => r.json())\n  .then(rellenar);\n\n{ \"id\": 7, \"nombre\": \"...\",\n  \"precio_venta\": \"...\" }", 13);
  tarjeta(s, 7.5, 3.95, 5.2, 1.9, 'área del cliente', AZUL_SUAVE);
  bloque(s, 7.7, 4.05, 4.8, 1.7, 'Área del cliente',
    'Acepta, rechaza o pide otro presupuesto y lo paga. Ve sus pedidos. Cada consulta va filtrada por su cuenta.', 14);
  conclusion(s, 'Probado contra XAMPP: altas, cambios, borrados, foto falsa, API sin sesión (403) y presupuesto ajeno.', 6.05);
  s.addNotes('AJAX con JSON: la página pide el registro a admin/api.php, que solo responde al Administrador. Cada camino se probó con peticiones automáticas antes de darlo por bueno.');

  /* 16. Puntos fuertes y débiles */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Capa lógica' });
  s.addText('Puntos fuertes y débiles', { placeholder: 'titulo' });
  tarjeta(s, 0.6, 1.45, 5.95, 4.4, 'fuertes');
  bloque(s, 0.85, 1.6, 5.5, 4.1, 'Fuertes',
    'La base de datos vigila las reglas y las ventas van en transacciones.\nNingún precio viene del navegador; el pago va firmado.\nSin inyección SQL: todo con consultas preparadas.\nUn idioma nuevo no cambia ninguna tabla.\nCambiar a Redsys real es cambiar la pasarela, no la compra.', 18, VERDE);
  tarjeta(s, 6.75, 1.45, 5.95, 4.4, 'débiles');
  bloque(s, 7.0, 1.6, 5.5, 4.1, 'Débiles',
    'La pasarela no cobra, y damos el pago por bueno cuando vuelve el navegador (Redsys real avisa de servidor a servidor).\nSolo tarjeta: faltan Bizum y transferencia.\nLa web no manda correos.\nEl transporte se cierra en el presupuesto.', 18, ROJO);
  s.addNotes('Somos honestos con lo que falta: con un comercio real, el pedido se daría por pagado con la notificación de Redsys, no con la vuelta del navegador.');

  /* 17. Cierre */
  pres.addSection({ title: 'Resumen' });
  s = pres.addSlide({ masterName: 'CIERRE', sectionTitle: 'Resumen' });
  s.addText('La capa de datos de Hermagas', { placeholder: 'titulo' });
  const piezas = [['MariaDB', '25 tablas, español e inglés'], ['PDO', 'Consultas preparadas y transacciones'], ['Cesta', 'En la sesión, sin precios'], ['Pago', 'Pasarela firmada, como Redsys']];
  piezas.forEach(([pieza, papel], i) => {
    const x = 0.8 + i * 3.0;
    s.addShape('roundRect', { x, y: 2.0, w: 2.7, h: 2.2, fill: { color: MARINO_CLARO }, line: { color: MARINO_CLARO }, rectRadius: 0.08, objectName: `pieza ${pieza}` });
    s.addText([
      { text: pieza, options: { fontFace: FUENTE_TITULOS, fontSize: 24, bold: true, color: NARANJA, breakLine: true } },
      { text: papel, options: { fontSize: 15, color: SOBRE_MARINO } },
    ], { x: x + 0.2, y: 2.1, w: 2.3, h: 2.0, align: 'center', valign: 'middle', fontFace: FUENTE_TEXTO, margin: 0, isTextBox: true });
  });
  s.addText('Fuentes: DB-Engines (julio de 2026), manual de integración por redirección de Redsys, Banco de España (12/11/2025), manual de PHP (PDO). Detalle y bibliografía en el informe SP7-BaseDatos.', {
    x: 0.8, y: 5.4, w: 11.7, h: 0.8, fontFace: FUENTE_TEXTO, fontSize: 13, color: SOBRE_MARINO, margin: 0, isTextBox: true,
  });
  s.addNotes('Resumen: MariaDB con textos por idioma, acceso con PDO, cesta en la sesión y pago firmado como Redsys. ¿Preguntas?');

  return pres;
}

/* ---------- Escribir el fichero ---------- */

/* pptxgenjs guarda en el .pptx (que es un ZIP) entradas de carpeta vacías.
   PowerPoint las ignora, pero OneDrive o SharePoint pueden negarse a abrir
   el fichero: se quitan. JSZip viene con pptxgenjs. */
async function quitarCarpetasDelZip(ruta) {
  const fs = require('fs');
  const JSZip = require(require.resolve('jszip', { paths: [require.resolve('pptxgenjs')] }));
  const zip = await JSZip.loadAsync(fs.readFileSync(ruta));
  Object.keys(zip.files).filter((nombre) => zip.files[nombre].dir).forEach((nombre) => { delete zip.files[nombre]; });
  fs.writeFileSync(ruta, await zip.generateAsync({ type: 'nodebuffer', compression: 'DEFLATE' }));
}

async function main() {
  require('fs').mkdirSync(SALIDA, { recursive: true });
  const ruta = path.join(SALIDA, 'SP7-Base-de-datos-y-pago.pptx');
  await presentacion().writeFile({ fileName: ruta });
  await quitarCarpetasDelZip(ruta);
  console.log('Escrito', ruta);
}

main().catch((error) => { console.error(error); process.exit(1); });
