/* =====================================================================
   Hermagas SL: Presentaciones del SP6 (PowerPoint)
   Genera los dos PowerPoint que pide el enunciado del SP6:
     presentaciones/SP6-1-Lenguajes-y-servidores.pptx
     presentaciones/SP6-2-Hosting.pptx
   Los datos son los del informe SP6-Servidores.tex (23/11/2026): si
   cambian allí, se cambian aquí y se vuelve a generar.

   Cómo se genera (desde la carpeta «Tecnologías web»):
       npm install pptxgenjs@3.12.0      (una vez, en cualquier carpeta)
       node codigo/sp6-presentaciones.js
   Si pptxgenjs se instaló en otra carpeta, se le dice a Node dónde está
   con la variable NODE_PATH (la carpeta node_modules de esa instalación).

   Cómo está hecho: tres diseños de diapositiva (portada, contenido y
   cierre) con su título en un hueco con nombre; cada diapositiva usa uno y
   le añade sus cajas, tablas y gráficos. Los colores son los de la web
   (marino y naranja de css/base.css). Las notas del orador van en cada
   diapositiva: cualquiera del grupo puede presentar (lo pide el profesor).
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
const TEXTO_SUAVE = '4A5A73';
const BORDE = 'C9D1DD';
const FONDO_SUAVE = 'F4F6FA';
const AZUL_SUAVE = 'E3EAF5';
const SOBRE_MARINO = 'D5DCEB';
const BLANCO = 'FFFFFF';

const FUENTE_TITULOS = 'Arial';
const FUENTE_TEXTO = 'Calibri';

const SALIDA = path.join(__dirname, '..', 'presentaciones');
const PIE = 'Hermagas SL  |  SP6  |  Tecnologías Web, Grupo 12';

/* ---------- Diseños de diapositiva comunes a las dos presentaciones ---------- */

function prepararPresentacion(titulo) {
  const pres = new pptxgen();
  pres.layout = 'LAYOUT_WIDE';              // 13,33 × 7,5 pulgadas
  pres.title = titulo;
  pres.author = 'Grupo 12: Luis Bretones Villegas, Natalia Egea Meseguer y Pablo Pastor Salmerón';
  pres.subject = 'Tecnologías Web, Subproblema 6';
  pres.theme = { headFontFace: FUENTE_TITULOS, bodyFontFace: FUENTE_TEXTO };

  pres.defineSlideMaster({
    title: 'PORTADA',
    background: { color: MARINO },
    objects: [
      { roundRect: { x: 0.8, y: 1.55, w: 1.1, h: 0.5, fill: { color: NARANJA }, rectRadius: 0.08 } },
      { text: { text: 'SP6', options: { x: 0.8, y: 1.55, w: 1.1, h: 0.5, align: 'center', valign: 'middle', fontFace: FUENTE_TITULOS, fontSize: 18, bold: true, color: MARINO, margin: 0 } } },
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

/* Caja de fondo gris claro con borde fino: la «tarjeta» de todas las diapositivas */
function tarjeta(slide, x, y, w, h, nombre, color = FONDO_SUAVE) {
  slide.addShape('roundRect', { x, y, w, h, fill: { color }, line: { color: BORDE, width: 0.75 }, rectRadius: 0.08, objectName: nombre });
}

/* Círculo naranja con un número o una letra: el motivo visual de las presentaciones */
function circulo(slide, x, y, texto, diametro = 0.55, fondo = NARANJA, letra = MARINO) {
  slide.addShape('ellipse', { x, y, w: diametro, h: diametro, fill: { color: fondo }, line: { color: fondo }, objectName: `circulo ${texto}` });
  slide.addText(texto, { x, y, w: diametro, h: diametro, align: 'center', valign: 'middle', fontFace: FUENTE_TITULOS, fontSize: diametro > 0.5 ? 18 : 14, bold: true, color: letra, margin: 0, isTextBox: true });
}

/* Texto con título en negrita y descripción debajo */
function bloque(slide, x, y, w, h, titulo, texto, tamano = 15, colorTitulo = MARINO, colorTexto = TEXTO_SUAVE) {
  slide.addText([
    { text: titulo, options: { bold: true, color: colorTitulo, fontSize: tamano + 2, breakLine: true } },
    { text: texto, options: { color: colorTexto, fontSize: tamano } },
  ], { x, y, w, h, valign: 'top', fontFace: FUENTE_TEXTO, margin: 0, paraSpaceAfter: 4, isTextBox: true });
}

/* Frase final de una diapositiva: lo que hay que recordar */
function conclusion(slide, texto, y = 6.15) {
  slide.addShape('roundRect', { x: 0.6, y, w: 12.1, h: 0.6, fill: { color: AZUL_SUAVE }, line: { color: AZUL_SUAVE }, rectRadius: 0.08, objectName: 'conclusión' });
  slide.addText(texto, { x: 0.85, y, w: 11.6, h: 0.6, valign: 'middle', fontFace: FUENTE_TEXTO, fontSize: 15, bold: true, color: MARINO, margin: 0, isTextBox: true });
}

/* Tabla con cabecera marina y filas alternas */
function tabla(slide, x, y, w, cabecera, filas, anchos, tamano = 13, altoFila = null) {
  const celdasCabecera = cabecera.map((texto) => ({ text: texto, options: { bold: true, color: BLANCO, fill: { color: MARINO } } }));
  const celdas = filas.map((fila, i) => fila.map((texto, j) => ({
    text: texto,
    options: { color: MARINO, bold: j === 0, fill: { color: i % 2 ? FONDO_SUAVE : BLANCO } },
  })));
  slide.addTable([celdasCabecera, ...celdas], {
    x, y, w, colW: anchos, fontFace: FUENTE_TEXTO, fontSize: tamano, valign: 'middle',
    ...(altoFila ? { rowH: altoFila } : {}),
    border: { type: 'solid', pt: 0.75, color: BORDE }, margin: [0.05, 0.1, 0.05, 0.1], autoPage: false,
  });
}

/* Opciones comunes de los gráficos: mismas letras y colores en todos */
const GRAFICO = {
  catAxisLabelColor: MARINO, valAxisLabelColor: TEXTO_SUAVE,
  catAxisLabelFontFace: '+mn-lt', valAxisLabelFontFace: '+mn-lt', dataLabelFontFace: '+mn-lt',
  titleFontFace: '+mj-lt', legendFontFace: '+mn-lt',
  catAxisLabelFontSize: 14, valAxisLabelFontSize: 12, dataLabelFontSize: 13,
  dataLabelColor: MARINO, titleColor: MARINO, titleFontSize: 16,
  valGridLine: { color: 'E3E7EE', size: 0.5 }, catGridLine: { style: 'none' },
};

/* =====================================================================
   PRESENTACIÓN 1: lenguajes de servidor y servidores web
   ===================================================================== */

function presentacionLenguajes() {
  const pres = prepararPresentacion('SP6: lenguajes del servidor y servidores web');

  /* 1. Portada */
  pres.addSection({ title: 'Portada' });
  let s = pres.addSlide({ masterName: 'PORTADA', sectionTitle: 'Portada' });
  s.addText('Lenguajes del servidor y servidores web', { placeholder: 'titulo' });
  s.addText('Qué tecnología usa la web de Hermagas SL en el servidor y por qué', { placeholder: 'subtitulo' });
  s.addNotes('Presentamos la primera parte del SP6: con qué lenguaje y con qué servidor web funciona la web de Hermagas, y con qué servidor la desarrollamos. Todo está detallado en el informe SP6-Servidores.');

  /* 2. Qué hace el servidor */
  pres.addSection({ title: 'Lenguajes y frameworks' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Lenguajes y frameworks' });
  s.addText('El navegador solo recibe HTML: el resto pasa en el servidor', { placeholder: 'titulo' });
  const pasos = [
    ['Navegador', 'Pide la ficha de una máquina'],
    ['Apache', 'Servidor web: recibe la petición'],
    ['PHP', 'Ejecuta maquina.php'],
    ['MariaDB', 'Devuelve los datos de la máquina'],
  ];
  pasos.forEach(([nombre, texto], i) => {
    const x = 0.6 + i * 3.15;
    tarjeta(s, x, 1.7, 2.75, 2.2, `paso ${nombre}`);
    circulo(s, x + 0.25, 1.95, String(i + 1));
    bloque(s, x + 0.25, 2.65, 2.3, 1.2, nombre, texto, 15);
    if (i < pasos.length - 1) {
      s.addShape('rightArrow', { x: x + 2.82, y: 2.6, w: 0.28, h: 0.4, fill: { color: NARANJA }, line: { color: NARANJA }, objectName: `flecha ${i + 1}` });
    }
  });
  bloque(s, 0.6, 4.3, 12.1, 1.5, 'Lo que solo puede hacer el servidor',
    'Comprobar una contraseña, leer el catálogo de la base de datos, guardar un presupuesto y decidir quién ve el panel. El resultado vuelve al navegador como HTML, así que el navegador no sabe en qué lenguaje se ha programado.', 16);
  conclusion(s, 'Ese programa del servidor se puede escribir en muchos lenguajes: hay que elegir uno.');
  s.addNotes('Recordamos el reparto: el navegador entiende HTML, CSS y JavaScript (SP5). Todo lo que tiene que ver con datos y seguridad pasa en el servidor. El ejemplo es una petición real de nuestra web: la ficha de una máquina.');

  /* 3. Lenguajes más usados: gráfico */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Lenguajes y frameworks' });
  s.addText('PHP mueve siete de cada diez webs', { placeholder: 'titulo' });
  s.addChart(pres.charts.BAR, [{
    name: 'Cuota de uso',
    labels: ['PHP', 'JavaScript (Node.js)', 'Ruby', 'Java', 'Scala', 'ASP.NET (C#)', 'Python'],
    values: [70.2, 7.2, 7.0, 5.5, 5.1, 4.2, 1.2],
  }], {
    ...GRAFICO, x: 0.6, y: 1.4, w: 7.6, h: 4.6, barDir: 'bar', catAxisOrientation: 'maxMin',
    chartColors: [NARANJA], showValue: true, dataLabelPosition: 'outEnd', dataLabelFormatCode: '0.0"%"',
    valAxisHidden: true, valAxisMaxVal: 80, showLegend: false,
    showTitle: true, title: 'Sitios web por lenguaje del servidor (%)', barGapWidthPct: 60,
  });
  tarjeta(s, 8.6, 1.5, 4.1, 4.4, 'lectura del gráfico');
  bloque(s, 8.85, 1.7, 3.6, 4.1, 'Cómo leerlo',
    'Cuota entre los sitios cuyo lenguaje se conoce (W3Techs, 27/08/2026).\n\nPHP domina por los millones de webs pequeñas con WordPress, pero baja poco a poco: 74,2 % en junio de 2025.\n\nEntre los 1000 sitios más visitados, JavaScript llega al 30,5 %.', 15);
  conclusion(s, 'Para una web pequeña como la de Hermagas, PHP es lo más habitual y lo que admite cualquier hosting.');
  s.addNotes('Datos de W3Techs. Matiz importante: cuenta sitios, no visitas. Las webs grandes usan más JavaScript, Java o Python; las pequeñas, sobre todo PHP.');

  /* 4. Comparativa de lenguajes */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Lenguajes y frameworks' });
  s.addText('Cada lenguaje encaja en un tipo de proyecto', { placeholder: 'titulo' });
  const lenguajes = [
    ['PHP', 'Nació para la web; el código va dentro del HTML. Lo admite cualquier hosting compartido.', 'Webs de contenido y tiendas pequeñas'],
    ['JavaScript (Node.js)', 'El mismo lenguaje que el navegador; muchas conexiones a la vez.', 'Tiempo real y APIs; necesita VPS o nube'],
    ['Java', 'Compilado, tipos estrictos, muy robusto.', 'Bancos, administraciones, grandes empresas'],
    ['C# (ASP.NET)', 'El de Microsoft; desde .NET Core también en Linux.', 'Empresas con tecnología Microsoft'],
    ['Python', 'Fácil de leer; fuerte en datos e inteligencia artificial.', 'Webs con cálculo o análisis detrás'],
    ['Ruby', 'Muy legible; casi siempre con Ruby on Rails.', 'Productos que tienen que salir rápido'],
  ];
  lenguajes.forEach(([nombre, rasgo, uso], i) => {
    const x = 0.6 + (i % 3) * 4.1;
    const y = 1.45 + Math.floor(i / 3) * 2.45;
    tarjeta(s, x, y, 3.8, 2.2, `lenguaje ${nombre}`, i === 0 ? AZUL_SUAVE : FONDO_SUAVE);
    s.addText([
      { text: nombre, options: { bold: true, fontSize: 18, color: MARINO, breakLine: true } },
      { text: rasgo, options: { fontSize: 14, color: TEXTO_SUAVE, breakLine: true } },
      { text: uso, options: { fontSize: 14, color: NARANJA_TEXTO, bold: true } },
    ], { x: x + 0.25, y: y + 0.15, w: 3.3, h: 1.95, valign: 'top', fontFace: FUENTE_TEXTO, margin: 0, paraSpaceAfter: 6, isTextBox: true });
  });
  s.addNotes('Las tarjetas resumen la tabla del informe. La de PHP va resaltada porque es la nuestra.');

  /* 5. Frameworks */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Lenguajes y frameworks' });
  s.addText('Un framework es el esqueleto ya hecho de la aplicación', { placeholder: 'titulo' });
  tarjeta(s, 0.6, 1.45, 4.0, 4.4, 'qué es un framework');
  bloque(s, 0.85, 1.65, 3.5, 4.0, 'Qué trae hecho',
    'Dirigir cada dirección a su código, plantillas, acceso a la base de datos, sesiones, validación y protección contra ataques.\n\nA cambio impone su forma de organizar el código y hay que aprenderlo además del lenguaje.', 15);
  tabla(s, 4.9, 1.45, 7.8, ['Framework', 'Lenguaje', 'Lo que lo distingue'], [
    ['Laravel', 'PHP', 'El más popular de PHP; muy bien documentado'],
    ['Symfony', 'PHP', 'Componentes estables para proyectos largos'],
    ['Express', 'JavaScript', 'Mínimo: enrutado y poco más'],
    ['Django', 'Python', 'Panel de administración automático'],
    ['Spring Boot', 'Java', 'Estándar en empresas grandes'],
    ['ASP.NET Core', 'C#', 'Rápido y multiplataforma'],
    ['Ruby on Rails', 'Ruby', 'Convención antes que configuración'],
  ], [1.9, 1.5, 4.4], 15, 0.55);
  s.addNotes('Express era nuestra opción hasta que los profesores indicaron PHP el 23 de noviembre. Si la web creciera, el paso natural sería Laravel.');

  /* 6. Nuestra elección */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Lenguajes y frameworks' });
  s.addText('Hermagas: PHP, sin framework', { placeholder: 'titulo' });
  const motivos = [
    ['Lo indicaron los profesores', 'El 23/11/2026 pasamos de Node.js a PHP; la web ya funciona así.'],
    ['Lo admite cualquier hosting', 'El compartido es el más barato para el cliente, y hay gratuitos.'],
    ['La web es pequeña', '46 páginas y unas veinte tablas: un framework no compensa.'],
    ['Entendemos cada línea', 'Seguridad, sesiones y formularios en pocos ficheros propios.'],
  ];
  motivos.forEach(([titulo, texto], i) => {
    const y = 1.45 + i * 1.15;
    circulo(s, 0.6, y + 0.1, String(i + 1));
    bloque(s, 1.35, y, 6.6, 1.05, titulo, texto, 15);
  });
  tarjeta(s, 8.4, 1.45, 4.3, 3.0, 'si la web crece', AZUL_SUAVE);
  bloque(s, 8.65, 1.65, 3.8, 2.7, 'Si la web crece',
    'Más perfiles, una tienda grande o una aplicación móvil: el siguiente paso es Laravel.\n\nMismo lenguaje y mismo hosting, así que no se tira nada de lo hecho.', 16);
  s.addNotes('Cuatro motivos. El cuarto es importante para el equipo: sin framework sabemos qué hace cada línea. El punto débil es que la seguridad básica la hemos programado nosotros.');

  /* 7. Correspondencia lenguaje, sistema y servidor */
  pres.addSection({ title: 'Servidores web' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Servidores web' });
  s.addText('Lenguaje, sistema y servidor: cuestión de costumbre', { placeholder: 'titulo' });
  tabla(s, 0.6, 1.45, 12.1, ['Lenguaje', 'Sistema', 'Servidor web', 'Cómo se conectan'], [
    ['PHP (LAMP / XAMPP)', 'Linux / Windows', 'Apache, Nginx, LiteSpeed', 'El servidor web pasa cada .php a PHP'],
    ['C# (ASP.NET)', 'Windows (y Linux)', 'IIS', 'IIS ejecuta ASP.NET directamente'],
    ['JavaScript (Node.js)', 'Linux', 'Nginx delante', 'Node.js es su propio servidor; Nginx hace de puerta'],
    ['Python', 'Linux', 'Nginx delante', 'Gunicorn ejecuta el programa; Nginx le pasa las peticiones'],
    ['Java', 'Linux o Windows', 'Tomcat', 'Tomcat ejecuta la aplicación Java'],
  ], [2.6, 2.1, 2.7, 4.7], 15, 0.62);
  conclusion(s, 'PHP es el más independiente: desarrollamos en Windows con XAMPP y publicamos en Linux sin cambiar el código.', 5.55);
  s.addNotes('La única combinación atada de verdad es IIS, que solo existe en Windows. Al pasar de Windows a Linux hay que cuidar mayúsculas en los nombres de fichero: nuestro código usa siempre minúsculas.');

  /* 8. Cómo funciona un servidor web */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Servidores web' });
  s.addText('Un servidor web responde peticiones HTTP', { placeholder: 'titulo' });
  tarjeta(s, 0.6, 1.45, 5.9, 2.2, 'petición', MARINO);
  s.addText([
    { text: 'Petición del navegador', options: { bold: true, color: NARANJA, fontFace: FUENTE_TEXTO, fontSize: 15, breakLine: true } },
    { text: 'GET /maquina.php?maquina=…-1 HTTP/1.1', options: { color: BLANCO, breakLine: true } },
    { text: 'Host: hermagas.es', options: { color: BLANCO, breakLine: true } },
    { text: 'Cookie: hermagas=4f1c…', options: { color: BLANCO } },
  ], { x: 0.85, y: 1.6, w: 5.5, h: 1.95, fontFace: 'Courier New', fontSize: 14, valign: 'top', margin: 0, paraSpaceAfter: 4, isTextBox: true });
  tarjeta(s, 6.8, 1.45, 5.9, 2.2, 'respuesta', MARINO);
  s.addText([
    { text: 'Respuesta del servidor', options: { bold: true, color: NARANJA, fontFace: FUENTE_TEXTO, fontSize: 15, breakLine: true } },
    { text: 'HTTP/1.1 200 OK', options: { color: BLANCO, breakLine: true } },
    { text: 'Content-Type: text/html', options: { color: BLANCO, breakLine: true } },
    { text: '<!DOCTYPE html> …', options: { color: BLANCO } },
  ], { x: 7.05, y: 1.6, w: 5.5, h: 1.95, fontFace: 'Courier New', fontSize: 14, valign: 'top', margin: 0, paraSpaceAfter: 4, isTextBox: true });
  const codigos = [['200', 'Correcto'], ['302', 'Redirección (tras un formulario)'], ['404', 'No existe'], ['500', 'Error del programa']];
  codigos.forEach(([codigo, texto], i) => {
    const x = 0.6 + i * 3.1;
    circulo(s, x, 4.05, codigo, 0.75, i === 0 ? VERDE : NARANJA, i === 0 ? BLANCO : MARINO);
    s.addText(texto, { x: x + 0.85, y: 4.05, w: 2.1, h: 0.75, valign: 'middle', fontFace: FUENTE_TEXTO, fontSize: 14, color: MARINO, margin: 0, isTextBox: true });
  });
  bloque(s, 0.6, 5.05, 12.1, 1.0, 'Estático y dinámico',
    'Fotos y CSS se leen del disco tal cual; las páginas .php se generan en cada petición. Una página nuestra supone unas veinte peticiones.', 15);
  s.addNotes('Explicar con el ejemplo: el navegador pide, Apache ve que es .php y se lo pasa a PHP, PHP consulta MariaDB y devuelve HTML. Los códigos de estado los usamos de verdad: 302 tras enviar un formulario y 404 si la máquina no existe.');

  /* 9. Cuota de servidores web */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Servidores web' });
  s.addText('Nginx, Cloudflare y Apache se reparten la web', { placeholder: 'titulo' });
  s.addChart(pres.charts.BAR, [{
    name: 'Cuota de uso', labels: ['Nginx', 'Cloudflare', 'Apache'], values: [32.7, 27.1, 23.9],
  }], {
    ...GRAFICO, x: 0.6, y: 1.4, w: 7.2, h: 4.4, barDir: 'col', chartColors: [NARANJA],
    showValue: true, dataLabelPosition: 'outEnd', dataLabelFormatCode: '0.0"%"',
    valAxisHidden: true, valAxisMaxVal: 40, showLegend: false,
    showTitle: true, title: 'Sitios por servidor web (W3Techs, marzo de 2026, %)', barGapWidthPct: 80,
  });
  tarjeta(s, 8.2, 1.5, 4.5, 4.3, 'notas de la cuota');
  bloque(s, 8.45, 1.7, 4.0, 4.0, 'Matices',
    'LiteSpeed ronda el 15 % (otra instantánea de 2026).\n\nCloudflare no se instala: es una red que se pone delante de la web.\n\nNetcraft, que cuenta de otra forma, da Nginx 20,4 %, Cloudflare 16,7 % y Apache 11,5 % (julio de 2026).', 15);
  conclusion(s, 'Las cifras cambian según quién cuenta, pero el podio es el mismo.', 6.05);
  s.addNotes('Dos fuentes que miden distinto: W3Techs cuenta los sitios cuyo servidor conoce; Netcraft, todos los sitios.');

  /* 10. Comparativa de servidores web */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Servidores web' });
  s.addText('Qué servidor web elegir', { placeholder: 'titulo' });
  tabla(s, 0.6, 1.45, 12.1, ['Servidor', 'Licencia', 'Sistemas', 'Lo mejor', 'Lo peor'], [
    ['Apache', 'Libre', 'Todos', 'Muy configurable; .htaccess por carpeta', 'Más pesado con muchas conexiones'],
    ['Nginx', 'Libre', 'Linux, Windows', 'Muchas conexiones con poca memoria', 'Sin .htaccess; PHP aparte'],
    ['LiteSpeed', 'Comercial (OpenLiteSpeed libre)', 'Linux', 'Entiende Apache y rinde como Nginx', 'La versión completa es de pago'],
    ['IIS', 'Con Windows', 'Solo Windows', 'Integrado con ASP.NET', 'Solo Windows Server'],
    ['Caddy', 'Libre', 'Todos', 'HTTPS automático', 'Menos usado y documentado'],
  ], [1.6, 2.6, 1.9, 3.2, 2.8], 15, 0.68);
  conclusion(s, 'Desarrollamos con Apache y el hosting recomendado usa LiteSpeed, que entiende la configuración de Apache.', 5.75);
  s.addNotes('No dependemos del servidor web: nuestra web solo necesita PHP y MariaDB. Por eso funciona igual en XAMPP (Apache) y en el hosting (LiteSpeed).');

  /* 11. Servidor de desarrollo */
  pres.addSection({ title: 'Servidor de desarrollo' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Servidor de desarrollo' });
  s.addText('Servidor de desarrollo del equipo: XAMPP', { placeholder: 'titulo' });
  const versiones = [['2.4.58', 'Apache'], ['8.2.12', 'PHP'], ['10.4.32', 'MariaDB']];
  versiones.forEach(([numero, nombre], i) => {
    const x = 0.6 + i * 2.6;
    tarjeta(s, x, 1.45, 2.35, 1.9, `versión ${nombre}`, AZUL_SUAVE);
    s.addText([
      { text: numero, options: { fontFace: FUENTE_TITULOS, fontSize: 30, bold: true, color: MARINO, breakLine: true } },
      { text: nombre, options: { fontSize: 15, color: TEXTO_SUAVE } },
    ], { x, y: 1.55, w: 2.35, h: 1.7, align: 'center', valign: 'middle', fontFace: FUENTE_TEXTO, margin: 0, isTextBox: true });
  });
  bloque(s, 0.6, 3.65, 7.4, 2.3, 'Por qué XAMPP',
    'Las tres piezas de nuestra web en un instalador, igual en los portátiles de los tres, con phpMyAdmin para ver la base de datos y mucha ayuda en internet.\n\nAviso: viene sin contraseña en la base de datos. Solo para desarrollar, nunca abierto a internet.', 15);
  tabla(s, 8.4, 1.45, 4.3, ['Alternativa', 'Por qué no'], [
    ['WampServer', 'Solo Windows'],
    ['Laragon', 'Solo Windows'],
    ['MAMP', 'Pro de pago'],
    ['Docker', 'Otra herramienta que aprender'],
  ], [1.7, 2.6], 14);
  s.addNotes('Versiones comprobadas en el portátil de Luis. Docker sería más fiel al servidor real, pero añade otra herramienta. Falta instalarlo en los portátiles de Natalia y Pablo.');

  /* 12. Cierre */
  pres.addSection({ title: 'Resumen' });
  s = pres.addSlide({ masterName: 'CIERRE', sectionTitle: 'Resumen' });
  s.addText('El stack de Hermagas', { placeholder: 'titulo' });
  const piezas = [['PHP 8', 'Lenguaje del servidor'], ['MariaDB', 'Base de datos'], ['Apache / LiteSpeed', 'Servidor web'], ['XAMPP', 'Desarrollo en cada portátil']];
  piezas.forEach(([pieza, papel], i) => {
    const x = 0.8 + i * 3.0;
    s.addShape('roundRect', { x, y: 2.0, w: 2.7, h: 2.2, fill: { color: MARINO_CLARO }, line: { color: MARINO_CLARO }, rectRadius: 0.08, objectName: `pieza ${pieza}` });
    s.addText([
      { text: pieza, options: { fontFace: FUENTE_TITULOS, fontSize: 22, bold: true, color: NARANJA, breakLine: true } },
      { text: papel, options: { fontSize: 15, color: SOBRE_MARINO } },
    ], { x: x + 0.2, y: 2.1, w: 2.3, h: 2.0, align: 'center', valign: 'middle', fontFace: FUENTE_TEXTO, margin: 0, isTextBox: true });
  });
  s.addText('Fuentes: W3Techs (lenguajes, agosto de 2026; servidores, marzo de 2026), Netcraft (julio de 2026) y Apache Friends. Detalle y bibliografía en el informe SP6-Servidores.', {
    x: 0.8, y: 5.4, w: 11.7, h: 0.8, fontFace: FUENTE_TEXTO, fontSize: 13, color: SOBRE_MARINO, margin: 0, isTextBox: true,
  });
  s.addNotes('Resumen en una frase: PHP con MariaDB, que corre en Apache (desarrollo) o LiteSpeed (hosting), y XAMPP en cada portátil. ¿Preguntas?');

  return pres;
}

/* =====================================================================
   PRESENTACIÓN 2: hosting comercial
   ===================================================================== */

function presentacionHosting() {
  const pres = prepararPresentacion('SP6: hosting comercial para Hermagas');

  /* 1. Portada */
  pres.addSection({ title: 'Portada' });
  let s = pres.addSlide({ masterName: 'PORTADA', sectionTitle: 'Portada' });
  s.addText('Dónde publicar la web de Hermagas', { placeholder: 'titulo' });
  s.addText('Tipos de hosting, servicios, comparativa de proveedores y recomendación', { placeholder: 'subtitulo' });
  s.addNotes('Segunda parte del SP6: qué se puede contratar, qué hay que mirar, qué proveedores hemos comparado y cuál recomendamos a Hermagas.');

  /* 2. Tipos de servidor */
  pres.addSection({ title: 'Qué se puede contratar' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Qué se puede contratar' });
  s.addText('Cuatro formas de alquilar un servidor', { placeholder: 'titulo' });
  const tipos = [
    ['Compartido', 'Cientos de webs en un servidor, cada una con su parte y sus límites.', 'Lo mantiene el proveedor', 'Webs pequeñas: Hermagas'],
    ['VPS', 'Una máquina virtual propia con recursos reservados.', 'Lo mantiene el cliente', 'Más visitas o programas propios'],
    ['Dedicado', 'Un servidor físico entero para un solo cliente.', 'Según contrato', 'Mucha carga; caro'],
    ['Cloud', 'Recursos que crecen o bajan y se pagan por uso.', 'El cliente, con herramientas', 'Tráfico muy variable'],
  ];
  tipos.forEach(([nombre, que, quien, para], i) => {
    const x = 0.6 + i * 3.08;
    tarjeta(s, x, 1.45, 2.85, 4.3, `tipo ${nombre}`, i === 0 ? AZUL_SUAVE : FONDO_SUAVE);
    circulo(s, x + 0.25, 1.7, String(i + 1));
    s.addText([
      { text: nombre, options: { bold: true, fontSize: 20, color: MARINO, breakLine: true } },
      { text: que, options: { fontSize: 16, color: TEXTO_SUAVE, breakLine: true } },
      { text: quien, options: { fontSize: 16, color: MARINO, breakLine: true } },
      { text: para, options: { fontSize: 16, bold: true, color: NARANJA_TEXTO } },
    ], { x: x + 0.25, y: 2.45, w: 2.4, h: 3.3, valign: 'top', fontFace: FUENTE_TEXTO, margin: 0, paraSpaceAfter: 8, isTextBox: true });
  });
  conclusion(s, 'Para la web de Hermagas basta un hosting compartido: el más barato, y el proveedor lo mantiene.');
  s.addNotes('El compartido va resaltado porque es el que recomendamos. Un VPS solo haría falta si necesitáramos programas propios en el servidor, como Node.js.');

  /* 3. Servicios */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Qué se puede contratar' });
  s.addText('Lo que hay que mirar antes de contratar', { placeholder: 'titulo' });
  const servicios = [
    ['Dominio', 'hermagas.es, a nombre de Hermagas'],
    ['HTTPS', 'Certificado gratis y renovación sola'],
    ['Correo', 'info@hermagas.es: buzones y espacio'],
    ['Copias', 'Diarias y recuperables por el cliente'],
    ['Ubicación', 'España o UE: más fácil con el RGPD'],
    ['PHP y base de datos', 'Versiones actuales y elegibles'],
    ['Soporte', 'En español, con chat o teléfono'],
    ['Renovación', 'El precio del 2.º año, con IVA'],
  ];
  servicios.forEach(([nombre, texto], i) => {
    const x = 0.6 + (i % 4) * 3.08;
    const y = 1.45 + Math.floor(i / 4) * 2.25;
    tarjeta(s, x, y, 2.85, 2.0, `servicio ${nombre}`);
    circulo(s, x + 0.25, y + 0.25, String.fromCharCode(65 + i), 0.45);
    bloque(s, x + 0.25, y + 0.85, 2.4, 1.05, nombre, texto, 14);
  });
  s.addNotes('Ocho cosas que debe conocer el cliente. Las más importantes para Hermagas: que el dominio esté a su nombre, copias diarias y mirar siempre el precio de renovación, no el de oferta.');

  /* 4. Requisitos de Hermagas */
  pres.addSection({ title: 'Comparativa' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Comparativa' });
  s.addText('Lo que necesita la web de Hermagas', { placeholder: 'titulo' });
  const requisitos = ['PHP 8.2 o posterior', 'Una base de datos MySQL o MariaDB', 'HTTPS para cobrar con tarjeta', 'Copias de seguridad diarias', 'Correo con el dominio de la empresa', 'Centro de datos en España o en la UE'];
  requisitos.forEach((texto, i) => {
    const x = 0.6 + (i % 2) * 6.15;
    const y = 1.5 + Math.floor(i / 2) * 1.2;
    circulo(s, x, y, '✓', 0.55, VERDE, BLANCO);
    s.addText(texto, { x: x + 0.75, y, w: 5.2, h: 0.55, valign: 'middle', fontFace: FUENTE_TEXTO, fontSize: 18, color: MARINO, margin: 0, isTextBox: true });
  });
  conclusion(s, 'Pocas visitas (empresa local de maquinaria): basta el plan compartido más pequeño de cada proveedor.', 5.3);
  s.addNotes('Con estos requisitos comparamos el plan más barato de cada proveedor.');

  /* 5. Tabla comparativa */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Comparativa' });
  s.addText('Cuatro proveedores y un gratuito', { placeholder: 'titulo' });
  tabla(s, 0.6, 1.4, 12.1, ['Plan', 'Precio publicado', 'Copias', 'Ubicación', 'Lo destacable'], [
    ['Raiola, SSD Inicio', '47,97 €/año sin IVA', 'Diarias', 'Madrid', 'BD ilimitadas; soporte en español'],
    ['Webempresa, Mini', '14,20 €/año (código); normal 142 €', '30 días y 12 meses', 'UE o EE. UU.', 'Dominio gratis el 1.er año'],
    ['Hostinger, Single', '1,49 €/mes pagando 48 meses', 'Semanales', 'A elegir', 'Renueva a 6,99 €/mes'],
    ['SiteGround, StartUp', '1,99 €/mes el 1.er año', 'Diarias', 'Europa', 'Renueva a 15,99 €/mes'],
    ['InfinityFree', 'Gratis', 'No anuncia', 'No dice', 'PHP 8.4, MariaDB 11.4, sin anuncios'],
  ], [2.5, 3.3, 1.9, 1.6, 2.8], 15, 0.72);
  s.addText('Precios de las webs oficiales el 23/11/2026. IONOS no se pudo consultar: su página daba error.', {
    x: 0.6, y: 6.0, w: 12.1, h: 0.4, fontFace: FUENTE_TEXTO, fontSize: 12, italic: true, color: TEXTO_SUAVE, margin: 0, isTextBox: true,
  });
  s.addNotes('Los precios son los de la web oficial de cada uno hoy, no de blogs de comparativas, que muchas veces llevan enlaces de afiliado.');

  /* 6. Oferta frente a renovación */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Comparativa' });
  s.addText('Las ofertas engañan: hay que mirar la renovación', { placeholder: 'titulo' });
  s.addChart(pres.charts.BAR, [
    { name: 'Primer año (oferta)', labels: ['Raiola', 'Webempresa', 'Hostinger', 'SiteGround'], values: [47.97, 14.20, 17.88, 23.88] },
    { name: 'Precio sin oferta o renovación', labels: ['Raiola', 'Webempresa', 'Hostinger', 'SiteGround'], values: [79.95, 142, 83.88, 191.88] },
  ], {
    ...GRAFICO, x: 0.6, y: 1.4, w: 8.0, h: 4.6, barDir: 'col', barGrouping: 'clustered',
    chartColors: [NARANJA, MARINO], showValue: true, dataLabelPosition: 'outEnd', dataLabelFormatCode: '0" €"',
    valAxisHidden: true, valAxisMaxVal: 220, showLegend: true, legendPos: 'b', legendFontSize: 13, legendColor: MARINO,
    showTitle: true, title: 'Euros al año, plan más barato', barGapWidthPct: 70,
  });
  tarjeta(s, 9.0, 1.5, 3.7, 4.4, 'lectura de la renovación');
  bloque(s, 9.25, 1.7, 3.2, 4.1, 'Ojo',
    'SiteGround multiplica por ocho al renovar.\n\nHostinger solo da su precio pagando cuatro años por adelantado.\n\nRaiola no publica su renovación: el dato es su precio sin oferta. Hay que preguntarlo.', 15);
  s.addNotes('Precio anual: mensual por doce. Hostinger no dice si incluye IVA; los demás, sin IVA. Para Raiola usamos el precio tachado de la página porque no publica la renovación.');

  /* 7. Recomendación */
  pres.addSection({ title: 'Recomendación' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Recomendación' });
  s.addText('Recomendamos Raiola Networks, Hosting SSD Inicio', { placeholder: 'titulo' });
  const razones = [
    ['Centro de datos en Madrid', 'Datos de los clientes en España y web rápida desde Almería.'],
    ['Copias diarias', 'Si algo se rompe, se vuelve al día anterior desde el panel.'],
    ['Todo lo que pide la web', 'PHP actual, bases de datos sin límite, HTTPS y correo.'],
    ['Soporte en español', 'Empresa española, con factura española.'],
    ['Sin trampas de entrada', 'No obliga a pagar varios años por adelantado.'],
  ];
  razones.forEach(([titulo, texto], i) => {
    const y = 1.45 + i * 0.92;
    circulo(s, 0.6, y + 0.05, String(i + 1), 0.5);
    bloque(s, 1.3, y, 6.8, 0.88, titulo, texto, 14);
  });
  tarjeta(s, 8.5, 1.45, 4.2, 3.1, 'alternativa', AZUL_SUAVE);
  bloque(s, 8.75, 1.65, 3.7, 2.8, 'Alternativa: Webempresa',
    'Si se prefiere el dominio incluido el primer año y copias más largas.\n\nHay que elegir el centro de datos de la UE y contar con 142 €/año desde el segundo año.', 15);
  s.addNotes('Cinco motivos. Si nos preguntan por qué no el más barato: Webempresa cuesta 142 euros desde el segundo año, y Hostinger hace copias solo semanales.');

  /* 8. Costes */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Recomendación' });
  s.addText('Lo que cuesta el primer año', { placeholder: 'titulo' });
  tarjeta(s, 0.6, 1.45, 4.6, 3.0, 'total del primer año', MARINO);
  s.addText([
    { text: '66,50 €', options: { fontFace: FUENTE_TITULOS, fontSize: 60, bold: true, color: NARANJA, breakLine: true } },
    { text: 'el primer año, con IVA y con el dominio', options: { fontSize: 16, color: SOBRE_MARINO } },
  ], { x: 0.8, y: 1.6, w: 4.2, h: 2.7, align: 'center', valign: 'middle', fontFace: FUENTE_TEXTO, margin: 0, isTextBox: true });
  tabla(s, 5.6, 1.45, 7.1, ['Concepto', 'Sin IVA', 'Con IVA'], [
    ['Hosting SSD Inicio (oferta)', '47,97 €', '58,04 €'],
    ['Dominio hermagas.es (OVHcloud)', '6,99 €', '8,46 €'],
    ['Total del primer año', '54,96 €', '66,50 €'],
  ], [3.7, 1.7, 1.7], 15);
  bloque(s, 5.6, 3.55, 7.1, 2.3, 'Desde el segundo año',
    'El hosting puede llegar a 79,95 € sin IVA (96,74 € con IVA), su precio sin oferta; hay que preguntar la renovación antes de contratar.\n\nSin coste de instalación: la web ya está hecha.', 15);
  s.addNotes('IVA del 21 por ciento. El dominio puede contratarse también en el propio Raiola; usamos el precio de renovación publicado por OVHcloud como referencia.');

  /* 9. Mantenimiento */
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Recomendación' });
  s.addText('Quién mantiene qué', { placeholder: 'titulo' });
  const papeles = [
    ['El proveedor', 'Servidor, sistema y PHP al día, copias diarias, certificado HTTPS y vigilancia del servidor.'],
    ['Quien mantiene la web', 'Cambiar de versión de PHP cuando se retire la antigua, revisar las copias cada mes y corregir fallos. Con contrato de mantenimiento.'],
    ['Hermagas', 'Renovación automática del dominio y del hosting con una tarjeta en vigor, y guardar las claves del panel.'],
  ];
  papeles.forEach(([quien, que], i) => {
    const x = 0.6 + i * 4.1;
    tarjeta(s, x, 1.45, 3.8, 3.2, `mantenimiento ${quien}`);
    circulo(s, x + 0.25, 1.7, String(i + 1));
    bloque(s, x + 0.25, 2.45, 3.3, 2.6, quien, que, 17);
  });
  conclusion(s, 'El dominio y la cuenta del hosting, siempre a nombre de Hermagas SL: así puede cambiar de proveedor cuando quiera.', 5.0);
  s.addNotes('Lo más importante para el cliente: que el dominio esté a su nombre y que la renovación sea automática. Si caduca el dominio, se caen la web y el correo.');

  /* 10. Nuestra publicación */
  pres.addSection({ title: 'Nuestra publicación' });
  s = pres.addSlide({ masterName: 'CONTENIDO', sectionTitle: 'Nuestra publicación' });
  s.addText('Mientras tanto: servidor gratuito y versión común', { placeholder: 'titulo' });
  bloque(s, 0.6, 1.45, 4.3, 3.6, 'Oracle Cloud, Always Free',
    'Máquina virtual gratuita en Madrid: Apache, PHP y MariaDB como nuestro XAMPP, con HTTPS y copias diarias.\n\nLa instala un script (servidor/instalar-oracle.sh). Más profesional que un hosting gratuito compartido, pero sin soporte: la mantenemos nosotros.', 15);
  const pasosPublicar = ['git pull', 'Probar en XAMPP', 'Anotar en la guía', 'commit y push', 'Avisar al grupo', 'Subir y ejecutar el script', 'Base de datos, si cambió', 'Comprobar'];
  pasosPublicar.forEach((texto, i) => {
    const x = 5.3 + (i % 2) * 3.7;
    const y = 1.45 + Math.floor(i / 2) * 1.05;
    tarjeta(s, x, y, 3.4, 0.85, `paso de publicación ${i + 1}`);
    circulo(s, x + 0.15, y + 0.17, String(i + 1), 0.5);
    s.addText(texto, { x: x + 0.8, y, w: 2.5, h: 0.85, valign: 'middle', fontFace: FUENTE_TEXTO, fontSize: 15, bold: true, color: MARINO, margin: 0, isTextBox: true });
  });
  conclusion(s, 'Solo se publica lo que ya está en git: cualquiera puede rehacer la versión común.', 5.9);
  s.addNotes('El 11/12/2026 cambiamos InfinityFree por Oracle Cloud: el profesor pide un hosting gratuito pero profesional. El procedimiento completo está en el informe y en la guía del equipo. Las contraseñas del servidor las crea el script allí y nunca salen de él.');

  /* 11. Cierre */
  pres.addSection({ title: 'Resumen' });
  s = pres.addSlide({ masterName: 'CIERRE', sectionTitle: 'Resumen' });
  s.addText('En resumen', { placeholder: 'titulo' });
  const ideas = [['Compartido', 'basta para Hermagas'], ['Raiola SSD Inicio', 'Madrid, copias diarias'], ['66,50 €', 'el primer año, todo incluido']];
  ideas.forEach(([grande, pequeno], i) => {
    const x = 0.8 + i * 4.0;
    s.addShape('roundRect', { x, y: 2.0, w: 3.6, h: 2.2, fill: { color: MARINO_CLARO }, line: { color: MARINO_CLARO }, rectRadius: 0.08, objectName: `idea ${grande}` });
    s.addText([
      { text: grande, options: { fontFace: FUENTE_TITULOS, fontSize: 26, bold: true, color: NARANJA, breakLine: true } },
      { text: pequeno, options: { fontSize: 16, color: SOBRE_MARINO } },
    ], { x: x + 0.2, y: 2.1, w: 3.2, h: 2.0, align: 'center', valign: 'middle', fontFace: FUENTE_TEXTO, margin: 0, isTextBox: true });
  });
  s.addText('Fuentes: webs oficiales de Raiola Networks, Webempresa, Hostinger, SiteGround, InfinityFree y OVHcloud (23/11/2026) y Oracle Cloud (11/12/2026). Detalle en el informe SP6-Servidores.', {
    x: 0.8, y: 5.4, w: 11.7, h: 0.8, fontFace: FUENTE_TEXTO, fontSize: 13, color: SOBRE_MARINO, margin: 0, isTextBox: true,
  });
  s.addNotes('Tres ideas para el cliente: compartido, Raiola y unos 66 euros el primer año. ¿Preguntas?');

  return pres;
}

/* ---------- Escribir los dos ficheros ---------- */

/* pptxgenjs guarda en el .pptx (que es un ZIP) entradas de carpeta vacías.
   PowerPoint las ignora, pero OneDrive o SharePoint pueden negarse a abrir
   el fichero: se quitan. JSZip viene con pptxgenjs. */
async function quitarCarpetasDelZip(ruta) {
  const fs = require('fs');
  const JSZip = require(require.resolve('jszip', { paths: [require.resolve('pptxgenjs')] }));
  const zip = await JSZip.loadAsync(fs.readFileSync(ruta));
  /* OJO: zip.remove(carpeta) borraría también todo lo de dentro; se quita
     solo la entrada de la carpeta del índice del ZIP */
  Object.keys(zip.files).filter((nombre) => zip.files[nombre].dir).forEach((nombre) => { delete zip.files[nombre]; });
  fs.writeFileSync(ruta, await zip.generateAsync({ type: 'nodebuffer', compression: 'DEFLATE' }));
}

async function main() {
  require('fs').mkdirSync(SALIDA, { recursive: true });
  const ficheros = [
    [presentacionLenguajes(), 'SP6-1-Lenguajes-y-servidores.pptx'],
    [presentacionHosting(), 'SP6-2-Hosting.pptx'],
  ];
  for (const [pres, nombre] of ficheros) {
    const ruta = path.join(SALIDA, nombre);
    await pres.writeFile({ fileName: ruta });
    await quitarCarpetasDelZip(ruta);
    console.log('Escrito', ruta);
  }
}

main().catch((error) => { console.error(error); process.exit(1); });
