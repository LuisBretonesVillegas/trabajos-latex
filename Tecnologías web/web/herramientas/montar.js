/* =====================================================================
   Hermagas SL · Montaje de las páginas
   Uso (desde la carpeta web/):   node herramientas/montar.js

   Para no repetir a mano la cabecera, el menú y el pie en cada página,
   cada página se escribe una sola vez en plantillas/paginas/ (solo su
   contenido) y este programa la mete en su «marco» (plantillas/marcos/),
   que tiene todo lo común. El resultado son los .html de siempre, que se
   abren sin servidor.

   Una página empieza con una ficha entre comentarios:

       <!--
       titulo: Venta y alquiler de maquinaria · Hermagas SL
       descripcion: Texto para los buscadores.
       marco: sitio            (sitio, suelta, panel-admin o panel-cliente; por defecto, sitio)
       pagina: maquinaria      (opción del menú que se marca como actual)
       guiones: datos.js sitio.js catalogo.js
       -->

   En el marco, {{titulo}}, {{descripcion}}, {{pagina}}, {{contenido}},
   {{guiones}} y {{base}} se sustituyen por los datos de cada página.
   {{base}} es la ruta hasta la raíz: '' en la raíz y '../' en una carpeta.

   No usa ninguna librería: solo Node.js. Cuando exista el servidor, este
   mismo reparto (marcos y páginas) pasará a ser sus plantillas.
   ===================================================================== */

'use strict';

const fs = require('fs');
const path = require('path');

const RAIZ = path.join(__dirname, '..');
const PAGINAS = path.join(RAIZ, 'plantillas', 'paginas');
const MARCOS = path.join(RAIZ, 'plantillas', 'marcos');

/* Lista todos los .html de una carpeta y de sus subcarpetas */
function listar(carpeta, relativa = '') {
  return fs.readdirSync(path.join(carpeta, relativa), { withFileTypes: true }).flatMap((entrada) => {
    const ruta = path.join(relativa, entrada.name);
    if (entrada.isDirectory()) return listar(carpeta, ruta);
    return entrada.name.endsWith('.html') ? [ruta] : [];
  });
}

/* Separa la ficha del principio (clave: valor) del contenido de la página */
function leerPagina(texto, ruta) {
  const partes = /^<!--\r?\n([\s\S]*?)\r?\n-->\r?\n/.exec(texto);
  if (!partes) throw new Error(`${ruta}: falta la ficha del principio`);
  const ficha = {};
  for (const linea of partes[1].split(/\r?\n/)) {
    const separador = linea.indexOf(':');
    if (separador > 0) ficha[linea.slice(0, separador).trim()] = linea.slice(separador + 1).trim();
  }
  if (!ficha.titulo) throw new Error(`${ruta}: la ficha no tiene título`);
  return { ficha, contenido: texto.slice(partes[0].length).trimEnd() };
}

const marcos = {};   // cada marco se lee una sola vez
function marco(nombre) {
  if (!marcos[nombre]) marcos[nombre] = fs.readFileSync(path.join(MARCOS, `${nombre}.html`), 'utf8');
  return marcos[nombre];
}

let total = 0;
for (const ruta of listar(PAGINAS)) {
  const { ficha, contenido } = leerPagina(fs.readFileSync(path.join(PAGINAS, ruta), 'utf8'), ruta);
  const base = '../'.repeat(ruta.split(path.sep).length - 1);
  const guiones = (ficha.guiones || '').split(/\s+/).filter(Boolean)
    .map((guion) => `  <script src="${base}js/${guion}"></script>`).join('\n');

  /* Todo lo que diga la ficha se puede usar en el marco: {{seccion}}, etc. */
  const datos = { descripcion: '', pagina: '', seccion: '', ...ficha, contenido, guiones, base };
  const aviso = `<!-- Página montada con herramientas/montar.js. No editar aquí: editar plantillas/paginas/${ruta.split(path.sep).join('/')} -->`;
  const html = marco(ficha.marco || 'sitio')
    .replace(/\{\{(\w+)\}\}/g, (todo, clave) => (clave in datos ? datos[clave] : todo))
    .replace('<html lang="es">', `<html lang="es">\n${aviso}`);

  const destino = path.join(RAIZ, ruta);
  fs.mkdirSync(path.dirname(destino), { recursive: true });
  fs.writeFileSync(destino, html.replace(/\r\n/g, '\n'), 'utf8');
  total += 1;
}

console.log(`${total} páginas montadas`);
