/* =====================================================================
   Hermagas SL · Catálogo (1 Venta y alquiler de maquinaria)
   Filtra, ordena y pagina las máquinas sin recargar la página.
   El estado de los filtros vive en la URL (?modalidad=alquiler&tipo=grua),
   así que una búsqueda se puede guardar, compartir o enlazar desde Inicio.

   Lo que llega por la URL es información de entrada y se filtra igual
   que un formulario: solo se aceptan los valores de una lista cerrada.
   ===================================================================== */

'use strict';

const POR_PAGINA = 6;
const ORDENES = ['recientes', 'precio-menor', 'precio-mayor', 'nombre'];
const MODALIDADES_FILTRO = ['todas', 'venta', 'alquiler'];

const formulario = document.getElementById('filtros');
const lista = document.getElementById('resultados');
const cuenta = document.getElementById('cuenta');
const pastillas = document.getElementById('pastillas');
const vacio = document.getElementById('sin-resultados');
const paginacion = document.getElementById('paginacion');
const selectorOrden = document.getElementById('orden');
const botonVer = document.getElementById('ver-resultados');

/* ---------- 1. Estado: leerlo de la URL filtrando cada valor ---------- */

function leerEstado() {
  const parametros = new URLSearchParams(window.location.search);
  const enLista = (valor, permitidos, porDefecto) => (permitidos.includes(valor) ? valor : porDefecto);
  const pagina = Number.parseInt(parametros.get('pagina'), 10);

  return {
    modalidad: enLista(parametros.get('modalidad'), MODALIDADES_FILTRO, 'todas'),
    tipo: parametros.getAll('tipo').filter((valor) => valor in TIPOS_MAQUINA),
    estado: parametros.getAll('estado').filter((valor) => valor in ESTADOS_MAQUINA),
    orden: enLista(parametros.get('orden'), ORDENES, 'recientes'),
    q: (parametros.get('q') || '').trim().slice(0, 60),   // búsqueda: máximo 60 caracteres
    pagina: Number.isInteger(pagina) && pagina > 0 ? pagina : 1
  };
}

function escribirEstado(estado) {
  const parametros = new URLSearchParams();
  if (estado.modalidad !== 'todas') parametros.set('modalidad', estado.modalidad);
  estado.tipo.forEach((valor) => parametros.append('tipo', valor));
  estado.estado.forEach((valor) => parametros.append('estado', valor));
  if (estado.orden !== 'recientes') parametros.set('orden', estado.orden);
  if (estado.q) parametros.set('q', estado.q);
  if (estado.pagina > 1) parametros.set('pagina', String(estado.pagina));
  const consulta = parametros.toString();
  history.replaceState(null, '', consulta ? `?${consulta}` : window.location.pathname);
}

let estado = leerEstado();

/* ---------- 2. Filtrar y ordenar ---------- */

/* Precio con el que se ordena: el de venta y, si no hay, el de alquiler.
   Las máquinas «a consultar» no tienen precio y van siempre al final. */
function precioParaOrdenar(maquina) {
  if (maquina.precio_consultar) return null;
  return maquina.precio_venta !== null ? maquina.precio_venta : maquina.precio_alquiler_dia;
}

function filtrar() {
  const buscado = normalizar(estado.q);

  const resultado = maquinasPublicadas().filter((maquina) => {
    /* Una máquina en «ambas» sale tanto en venta como en alquiler */
    const modalidad = estado.modalidad === 'todas'
      || maquina.modalidad === estado.modalidad
      || maquina.modalidad === 'ambas';
    const tipo = estado.tipo.length === 0 || estado.tipo.includes(maquina.tipo);
    const situacion = estado.estado.length === 0 || estado.estado.includes(maquina.estado);
    const texto = buscado === ''
      || normalizar(`${maquina.nombre} ${TIPOS_MAQUINA[maquina.tipo].singular}`).includes(buscado);
    return modalidad && tipo && situacion && texto;
  });

  const porPrecio = (sentido) => (a, b) => {
    const precioA = precioParaOrdenar(a);
    const precioB = precioParaOrdenar(b);
    if (precioA === null) return precioB === null ? 0 : 1;
    if (precioB === null) return -1;
    return sentido * (precioA - precioB);
  };
  const criterios = {
    recientes: (a, b) => b.creado_en.localeCompare(a.creado_en),
    'precio-menor': porPrecio(1),
    'precio-mayor': porPrecio(-1),
    nombre: (a, b) => a.nombre.localeCompare(b.nombre, 'es', { numeric: true })
  };
  return resultado.sort(criterios[estado.orden]);
}

/* ---------- 3. Pintar ---------- */

function pintarPastillas() {
  pastillas.replaceChildren();
  const anadir = (texto, quitar) => {
    const pastilla = crear('button', { type: 'button', class: 'pastilla' }, texto);
    pastilla.append(crear('span', { class: 'solo-lectores' }, t(' (quitar filtro)')), icono('cerrar'));
    pastilla.addEventListener('click', () => { quitar(); estado.pagina = 1; actualizar(); });
    pastillas.append(pastilla);
  };

  if (estado.q) anadir(t('Búsqueda: {texto}', { texto: estado.q }), () => { estado.q = ''; });
  if (estado.modalidad !== 'todas') anadir(MODALIDADES[estado.modalidad], () => { estado.modalidad = 'todas'; });
  estado.tipo.forEach((valor) => anadir(TIPOS_MAQUINA[valor].plural, () => {
    estado.tipo = estado.tipo.filter((otro) => otro !== valor);
  }));
  estado.estado.forEach((valor) => anadir(ESTADOS_MAQUINA[valor].largo, () => {
    estado.estado = estado.estado.filter((otro) => otro !== valor);
  }));
}

function pintarPaginacion(paginas) {
  paginacion.replaceChildren();
  paginacion.hidden = paginas <= 1;
  if (paginas <= 1) return;

  const boton = (contenido, pagina, etiqueta) => {
    const elemento = crear('button', { type: 'button', 'aria-label': etiqueta });
    elemento.append(contenido);
    if (pagina < 1 || pagina > paginas) elemento.disabled = true;
    if (pagina === estado.pagina && typeof contenido === 'string') elemento.setAttribute('aria-current', 'page');
    elemento.addEventListener('click', () => {
      estado.pagina = pagina;
      actualizar();
      document.getElementById('contenido').scrollIntoView();
    });
    return elemento;
  };

  paginacion.append(boton(icono('anterior'), estado.pagina - 1, t('Página anterior')));
  for (let pagina = 1; pagina <= paginas; pagina += 1) {
    paginacion.append(boton(String(pagina), pagina, t('Página {n}', { n: pagina })));
  }
  paginacion.append(boton(icono('siguiente'), estado.pagina + 1, t('Página siguiente')));
}

/* Pone el formulario como dice el estado (al cargar y al quitar una pastilla) */
function sincronizarFormulario() {
  formulario.querySelectorAll('input[name="modalidad"]').forEach((opcion) => {
    opcion.checked = opcion.value === estado.modalidad;
  });
  formulario.querySelectorAll('input[name="tipo"]').forEach((casilla) => {
    casilla.checked = estado.tipo.includes(casilla.value);
  });
  formulario.querySelectorAll('input[name="estado"]').forEach((casilla) => {
    casilla.checked = estado.estado.includes(casilla.value);
  });
  selectorOrden.value = estado.orden;
}

function actualizar() {
  const resultado = filtrar();
  const paginas = Math.max(1, Math.ceil(resultado.length / POR_PAGINA));
  estado.pagina = Math.min(estado.pagina, paginas);

  const inicio = (estado.pagina - 1) * POR_PAGINA;
  lista.replaceChildren(...resultado.slice(inicio, inicio + POR_PAGINA).map((maquina) => tarjetaMaquina(maquina)));

  const total = resultado.length;
  cuenta.textContent = t(total === 1 ? '1 máquina. Precios con IVA incluido' : '{n} máquinas. Precios con IVA incluido', { n: total });
  botonVer.textContent = t(total === 1 ? 'Ver 1 máquina' : 'Ver {n} máquinas', { n: total });
  vacio.hidden = total > 0;
  lista.hidden = total === 0;

  pintarPastillas();
  pintarPaginacion(paginas);
  sincronizarFormulario();
  escribirEstado(estado);
}

/* Número de máquinas junto a cada opción de «Tipo» y «Estado» */
function pintarRecuentos() {
  const publicadas = maquinasPublicadas();
  formulario.querySelectorAll('[data-recuento]').forEach((hueco) => {
    const [campo, valor] = hueco.dataset.recuento.split(':');
    hueco.textContent = String(publicadas.filter((maquina) => maquina[campo] === valor).length);
  });
}

/* ---------- 4. Eventos ---------- */

formulario.addEventListener('change', () => {
  const datos = new FormData(formulario);
  estado.modalidad = datos.get('modalidad');
  estado.tipo = datos.getAll('tipo');
  estado.estado = datos.getAll('estado');
  estado.pagina = 1;
  actualizar();
});

/* El formulario no se envía: filtra al momento */
formulario.addEventListener('submit', (evento) => evento.preventDefault());

function limpiarFiltros() {
  estado = { modalidad: 'todas', tipo: [], estado: [], orden: estado.orden, q: '', pagina: 1 };
  actualizar();
}
document.getElementById('limpiar').addEventListener('click', limpiarFiltros);
document.getElementById('limpiar-vacio').addEventListener('click', limpiarFiltros);

selectorOrden.addEventListener('change', () => {
  estado.orden = selectorOrden.value;
  estado.pagina = 1;
  actualizar();
});

/* En móvil los filtros son un panel lateral (ver js/sitio.js) */
const botonFiltros = document.getElementById('abrir-filtros');
botonFiltros.addEventListener('click', () => abrirPanel(formulario, 'filtros--abierto', botonFiltros));
document.getElementById('cerrar-filtros').addEventListener('click', cerrarPanel);
botonVer.addEventListener('click', cerrarPanel);

pintarRecuentos();
actualizar();
