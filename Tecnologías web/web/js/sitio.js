/* =====================================================================
   Hermagas SL · Comportamiento común del sitio público
   1. Utilidades (texto, precios, creación de elementos)
   2. Paneles laterales con velo (menú móvil, filtros)
   3. Menú principal: submenú de «Servicios»
   4. Capa de búsqueda
   5. Botón «Ir arriba»
   6. Aviso de cookies de la primera visita
   7. Tarjeta de máquina (la usan Inicio y el catálogo)
   ===================================================================== */

'use strict';

/* ---------- 1. Utilidades ---------- */

/* Quita acentos y pasa a minúsculas: «Grúa» -> «grua». Sirve para buscar. */
function normalizar(texto) {
  return String(texto).toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').trim();
}

/* Convierte un nombre en un trozo de URL: «Plataforma de tijera 12 m» ->
   «plataforma-de-tijera-12-m». La base de datos no guarda este texto: se
   genera siempre con esta función. */
function slug(texto) {
  return normalizar(texto).replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
}

/* Precio en euros con el formato del idioma (LOCALE, de js/textos.php):
   58685 -> «58.685 €» en español y «€58,685» en inglés */
function euros(cantidad) {
  const decimales = Number.isInteger(cantidad) ? 0 : 2;
  return new Intl.NumberFormat(LOCALE, {
    style: 'currency',
    currency: 'EUR',
    minimumFractionDigits: decimales,
    maximumFractionDigits: decimales,
    useGrouping: 'always'
  }).format(cantidad);
}

/* Crea un elemento con sus atributos y su texto. El texto se escribe con
   textContent, nunca con innerHTML: así un dato con etiquetas HTML se
   muestra como texto y no se ejecuta (protección frente a XSS). */
function crear(etiqueta, atributos = {}, texto = '') {
  const elemento = document.createElement(etiqueta);
  for (const [nombre, valor] of Object.entries(atributos)) {
    elemento.setAttribute(nombre, valor);
  }
  if (texto !== '') elemento.textContent = texto;
  return elemento;
}

function icono(nombre) {
  return crear('span', { class: `icono icono-${nombre}`, 'aria-hidden': 'true' });
}

/* ---------- 2. Paneles laterales con velo ---------- */
/* Un panel es una capa que entra desde un lado. Mientras está abierto, un
   velo tapa la página, que deja de desplazarse. Se cierra con su botón,
   con un clic en el velo o con la tecla Escape. */

const velo = document.getElementById('velo');
let panelAbierto = null;   // { panel, clase, boton }

function abrirPanel(panel, clase, boton) {
  cerrarPanel();
  panel.classList.add(clase);
  velo.hidden = false;
  document.body.classList.add('sin-desplazamiento');
  if (boton) boton.setAttribute('aria-expanded', 'true');
  panelAbierto = { panel, clase, boton };
  const primero = panel.querySelector('a, button, input');
  if (primero) primero.focus();
}

function cerrarPanel() {
  if (!panelAbierto) return;
  const { panel, clase, boton } = panelAbierto;
  panel.classList.remove(clase);
  velo.hidden = true;
  document.body.classList.remove('sin-desplazamiento');
  if (boton) {
    boton.setAttribute('aria-expanded', 'false');
    boton.focus();   // el foco vuelve al botón que abrió el panel
  }
  panelAbierto = null;
}

if (velo) velo.addEventListener('click', cerrarPanel);

/* ---------- 3. Menú principal ---------- */

const menu = document.getElementById('menu-principal');
const botonMenu = document.getElementById('abrir-menu');

if (menu && botonMenu) {
  botonMenu.addEventListener('click', () => abrirPanel(menu, 'menu--abierto', botonMenu));
  document.getElementById('cerrar-menu').addEventListener('click', cerrarPanel);
}

/* Submenús: cada botón despliega o recoge la lista que controla */
const esEscritorio = window.matchMedia('(min-width: 1200px)');   // el mismo corte que la cabecera en css/sitio.css

document.querySelectorAll('.menu__desplegar').forEach((boton) => {
  const submenu = document.getElementById(boton.getAttribute('aria-controls'));
  const elemento = boton.closest('.menu__elemento');

  const mostrar = (abierto) => {
    boton.setAttribute('aria-expanded', String(abierto));
    submenu.hidden = !abierto;
  };

  boton.addEventListener('click', () => mostrar(submenu.hidden));

  /* En escritorio también se abre al pasar el ratón y se cierra al salir */
  elemento.addEventListener('mouseenter', () => { if (esEscritorio.matches) mostrar(true); });
  elemento.addEventListener('mouseleave', () => { if (esEscritorio.matches) mostrar(false); });
  /* ...y al sacar el foco del teclado */
  elemento.addEventListener('focusout', (evento) => {
    if (esEscritorio.matches && !elemento.contains(evento.relatedTarget)) mostrar(false);
  });
});

/* ---------- 4. Capa de búsqueda ---------- */

const botonBuscar = document.getElementById('abrir-busqueda');
const capaBusqueda = document.getElementById('capa-busqueda');

function mostrarBusqueda(abierta) {
  capaBusqueda.hidden = !abierta;
  botonBuscar.setAttribute('aria-expanded', String(abierta));
  if (abierta) capaBusqueda.querySelector('input').focus();
}

if (botonBuscar && capaBusqueda) {
  botonBuscar.addEventListener('click', () => mostrarBusqueda(capaBusqueda.hidden));
}

/* Escape cierra lo que haya abierto: panel, búsqueda o submenú */
document.addEventListener('keydown', (evento) => {
  if (evento.key !== 'Escape') return;
  if (panelAbierto) {
    cerrarPanel();
  } else if (capaBusqueda && !capaBusqueda.hidden) {
    mostrarBusqueda(false);
    botonBuscar.focus();
  }
  document.querySelectorAll('.menu__desplegar[aria-expanded="true"]').forEach((boton) => {
    if (esEscritorio.matches) boton.click();
  });
});

/* ---------- 5. Botón «Ir arriba» ---------- */

const botonArriba = document.getElementById('ir-arriba');

if (botonArriba) {
  /* Solo aparece cuando se ha bajado más de una pantalla */
  window.addEventListener('scroll', () => {
    botonArriba.hidden = window.scrollY < window.innerHeight;
  }, { passive: true });
  botonArriba.addEventListener('click', () => window.scrollTo({ top: 0 }));
}

/* ---------- 6. Aviso de cookies ---------- */
/* Se enseña en la primera visita y bloquea la página hasta que se elige.
   La elección se guarda en el navegador (localStorage). */

const avisoCookies = document.getElementById('aviso-cookies');
const CLAVE_COOKIES = 'hermagas-cookies';

function leerPreferencia(clave) {
  try { return localStorage.getItem(clave); } catch (error) { return null; }
}
function guardarPreferencia(clave, valor) {
  try { localStorage.setItem(clave, valor); } catch (error) { /* navegación privada: no se guarda */ }
}

if (avisoCookies) {
  if (leerPreferencia(CLAVE_COOKIES) === null) {
    avisoCookies.hidden = false;
    document.body.classList.add('sin-desplazamiento');
  }
  avisoCookies.querySelectorAll('[data-cookies]').forEach((boton) => {
    boton.addEventListener('click', () => {
      guardarPreferencia(CLAVE_COOKIES, boton.dataset.cookies);   // «todas» o «necesarias»
      avisoCookies.hidden = true;
      document.body.classList.remove('sin-desplazamiento');
    });
  });
  /* «Configurar cookies», en el pie, vuelve a enseñar el aviso */
  document.querySelectorAll('[data-abrir-cookies]').forEach((enlace) => {
    enlace.addEventListener('click', (evento) => {
      evento.preventDefault();
      avisoCookies.hidden = false;
      avisoCookies.querySelector('button').focus();
    });
  });
}

/* ---------- 7. Tarjeta de máquina ---------- */

/* Texto del precio según lo que tenga la máquina */
function precioMaquina(maquina) {
  const precio = crear('p', { class: 'tarjeta__precio' });
  const venta = maquina.precio_venta;
  const alquiler = maquina.precio_alquiler_dia;

  if (maquina.precio_consultar || (venta === null && alquiler === null)) {
    precio.textContent = t('Precio: consultar');
  } else if (venta !== null && alquiler !== null) {
    precio.append(euros(venta) + ' ', crear('small', {}, t('o {precio} / día', { precio: euros(alquiler) })));
  } else if (venta !== null) {
    precio.append(euros(venta));   // «IVA incluido» ya lo dice la cabecera de la lista
  } else {
    precio.append(euros(alquiler) + ' ', crear('small', {}, t('/ día')));
  }
  return precio;
}

/* Devuelve el <article> de una máquina. rutaBase: '' o '../' según la página. */
function tarjetaMaquina(maquina, nivelTitulo = 'h3') {
  const tarjeta = crear('article', { class: 'tarjeta tarjeta--enlace' });

  const foto = crear('div', { class: 'tarjeta__foto' });
  foto.append(crear('img', {
    src: `img/${maquina.foto}`,
    alt: maquina.nombre,
    width: '960',
    height: '640',
    loading: 'lazy'
  }));
  const etiquetas = crear('div', { class: 'tarjeta__etiquetas' });
  const claseModalidad = maquina.modalidad === 'alquiler' ? 'etiqueta--naranja' : 'etiqueta--marino';
  etiquetas.append(
    crear('span', { class: `etiqueta ${claseModalidad}` }, MODALIDADES[maquina.modalidad]),
    crear('span', { class: 'etiqueta' }, ESTADOS_MAQUINA[maquina.estado].corto)
  );
  foto.append(etiquetas);

  const cuerpo = crear('div', { class: 'tarjeta__cuerpo' });
  const enlace = crear('a', {
    class: 'enlace-flecha',
    href: `maquina.php?maquina=${maquina.direccion}`
  }, t('Ver ficha'));
  enlace.append(crear('span', { class: 'solo-lectores' }, t(' de {nombre}', { nombre: maquina.nombre })), icono('flecha'));
  cuerpo.append(
    crear(nivelTitulo, {}, maquina.nombre),
    crear('p', { class: 'tarjeta__dato' }, `${TIPOS_MAQUINA[maquina.tipo].singular}, ${maquina.anio}`),
    precioMaquina(maquina),
    enlace
  );

  tarjeta.append(foto, cuerpo);
  return tarjeta;
}

/* ---------- 8. Opción del menú de la página en la que se está ---------- */
/* Cada página dice cuál es en <body data-pagina="...">; su enlace del menú
   se marca con aria-current para que se vea subrayado y lo lea el lector. */
document.querySelectorAll(`.menu__enlace[data-pagina="${document.body.dataset.pagina}"]`)
  .forEach((enlace) => enlace.setAttribute('aria-current', 'page'));

/* ---------- 9. Bloques que dependen de una opción ---------- */
/* <div data-visible-si="entrega=transporte_incluido"> solo se ve mientras
   esté elegida esa opción. Lo oculto no se valida (js/validacion.js). */
document.querySelectorAll('[data-visible-si]').forEach((bloque) => {
  const [nombre, valor] = bloque.dataset.visibleSi.split('=');
  const opciones = document.querySelectorAll(`input[name="${nombre}"]`);
  const actualizar = () => {
    const elegida = [...opciones].find((opcion) => opcion.checked);
    bloque.hidden = !elegida || elegida.value !== valor;
  };
  opciones.forEach((opcion) => opcion.addEventListener('change', actualizar));
  actualizar();
});

/* Solo se enseña lo publicado: los borradores y las ocultas no salen */
function maquinasPublicadas() {
  return MAQUINAS.filter((maquina) => maquina.estado_publicacion === 'publicada');
}
