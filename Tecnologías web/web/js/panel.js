/* =====================================================================
   Hermagas SL · Paneles privados (Administrador y Cliente registrado)
   1. Menú lateral: cada nivel se despliega y se recoge con su botón, y el
      navegador recuerda cómo se dejó.
   2. Opción del menú de la página en la que se está.
   3. En móvil el menú lateral es una capa que se abre con un botón.
   4. Fecha de hoy en la cabecera del panel.
   5. Listados: filtros y búsqueda sobre las filas de una tabla.
   6. Operaciones del menú («Editar máquinas», «Responder presupuestos»...):
      se elige el registro en una lista y se rellena su formulario.
   ===================================================================== */

'use strict';

/* ---------- 1. Niveles desplegables ---------- */
/* Un botón con data-desplegar controla la lista cuyo id está en su
   aria-controls. aria-expanded dice al lector de pantalla (y al CSS, que
   gira la flecha) si la lista está abierta. */

const CLAVE_MENU = `hermagas-menu-${document.body.dataset.area}`;

function leerMenu() {
  try {
    return JSON.parse(localStorage.getItem(CLAVE_MENU)) || {};
  } catch (error) {
    return {};   // sin permiso para guardar o dato estropeado: todo abierto
  }
}

function guardarMenu(estadoMenu) {
  try { localStorage.setItem(CLAVE_MENU, JSON.stringify(estadoMenu)); } catch (error) { /* no se guarda */ }
}

const estadoMenu = leerMenu();   // { 'id-de-la-lista': true (abierta) | false (recogida) }

function desplegar(boton, abierto) {
  const lista = document.getElementById(boton.getAttribute('aria-controls'));
  boton.setAttribute('aria-expanded', String(abierto));
  lista.hidden = !abierto;
}

/* ---------- 2. Opción actual del menú ---------- */
/* Cada página dice cuál es en <body data-pagina="...">. Se marca su
   subopción y la sección a la que pertenece. Se hace antes de recoger
   niveles, para no recoger nunca el que contiene la página actual. */

const paginaActual = document.body.dataset.pagina;
const direccionActual = (window.location.pathname.split('/').pop() || 'index.php') + window.location.search;

/* Dos subopciones pueden llevar a la misma página con distinto filtro
   («Pendientes de Hermagas» y «Todos los presupuestos»): se marca la que
   coincide con la dirección completa y, si no hay ninguna, la de la página */
const enlacesPagina = [...document.querySelectorAll(`.lateral [data-pagina="${paginaActual}"]`)];
const enlaceActual = enlacesPagina.find((enlace) => enlace.getAttribute('href') === direccionActual) || enlacesPagina[0];
if (enlaceActual) enlaceActual.setAttribute('aria-current', 'page');
document.querySelectorAll('.lateral [data-seccion]').forEach((enlace) => {
  if (enlace.dataset.seccion === document.body.dataset.seccion) enlace.closest('.lateral__fila').classList.add('lateral__fila--actual');
});

document.querySelectorAll('[data-desplegar]').forEach((boton) => {
  const id = boton.getAttribute('aria-controls');
  const lista = document.getElementById(id);

  /* Estado inicial: el guardado, salvo que dentro esté la página actual */
  const contieneActual = lista.querySelector('[aria-current="page"]') !== null;
  if (estadoMenu[id] === false && !contieneActual) desplegar(boton, false);

  boton.addEventListener('click', () => {
    const abierto = lista.hidden;   // si estaba recogida, se abre
    desplegar(boton, abierto);
    estadoMenu[id] = abierto;
    guardarMenu(estadoMenu);
  });
});

/* ---------- 3. Menú lateral como capa en móvil ---------- */

const lateral = document.getElementById('menu-lateral');
const botonLateral = document.getElementById('abrir-lateral');
const velo = document.getElementById('velo');

function mostrarLateral(abierto) {
  lateral.classList.toggle('lateral--abierto', abierto);
  velo.hidden = !abierto;
  document.body.classList.toggle('sin-desplazamiento', abierto);
  botonLateral.setAttribute('aria-expanded', String(abierto));
  if (abierto) lateral.querySelector('a').focus();
}

botonLateral.addEventListener('click', () => mostrarLateral(!lateral.classList.contains('lateral--abierto')));
velo.addEventListener('click', () => mostrarLateral(false));
document.addEventListener('keydown', (evento) => {
  if (evento.key === 'Escape' && lateral.classList.contains('lateral--abierto')) {
    mostrarLateral(false);
    botonLateral.focus();
  }
});

/* ---------- 4. Fecha de hoy ---------- */

const fecha = document.getElementById('fecha-hoy');
if (fecha) {
  const hoy = new Date();
  fecha.textContent = new Intl.DateTimeFormat(LOCALE, { dateStyle: 'full' }).format(hoy);
  fecha.dateTime = hoy.toISOString().slice(0, 10);
}

/* ---------- 5. Filtros de un listado ---------- */
/* Cada control con data-filtra="campo" filtra las filas por su atributo
   data-campo. El control data-filtra="q" busca en el texto de la fila.
   El valor inicial puede venir en la dirección (?estado=pagado): como es
   información de entrada, solo se acepta si es una opción de la lista. */

const sinAcentos = (texto) => texto.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');

const tablaFiltrable = document.querySelector('[data-tabla-filtrable]');
if (tablaFiltrable) {
  const filas = [...tablaFiltrable.querySelectorAll('tbody tr')];
  const controles = [...document.querySelectorAll('[data-filtra]')];
  const cuenta = document.getElementById('listado-cuenta');
  const vacio = document.getElementById('listado-vacio');
  const parametros = new URLSearchParams(window.location.search);

  const aplicar = () => {
    let visibles = 0;
    filas.forEach((fila) => {
      const coincide = controles.every((control) => {
        if (control.value === '') return true;
        if (control.dataset.filtra === 'q') return sinAcentos(fila.textContent).includes(sinAcentos(control.value.trim()));
        return fila.dataset[control.dataset.filtra] === control.value;
      });
      fila.hidden = !coincide;
      if (coincide) visibles += 1;
    });
    cuenta.textContent = t('{n} de {total}', { n: visibles, total: filas.length });
    vacio.hidden = visibles > 0;
  };

  controles.forEach((control) => {
    const pedido = parametros.get(control.dataset.filtra);
    if (pedido !== null) {
      const esOpcion = control.tagName !== 'SELECT' || [...control.options].some((opcion) => opcion.value === pedido);
      if (esOpcion) control.value = pedido.slice(0, 60);
    }
    control.addEventListener('input', aplicar);
  });
  aplicar();
}

/* ---------- 6. Elegir un registro y rellenar su formulario ---------- */
/* <select data-elegir="clientes" data-etiqueta="razon_social"> se llena con
   los registros de esa colección. Al elegir uno se enseña el bloque
   [data-elegido] y se rellenan sus campos (por su name o su data-ruta) y
   sus textos (data-dato). Los datos son de ejemplo (js/datos-panel.js). */

const selector = document.querySelector('[data-elegir]');
if (selector) {
  const coleccion = selector.dataset.elegir === 'maquinas' ? MAQUINAS : DATOS_PANEL[selector.dataset.elegir];
  const bloque = document.querySelector('[data-elegido]');
  const leer = (registro, ruta) => ruta.split('.').reduce((valor, clave) => (valor == null ? valor : valor[clave]), registro);

  coleccion.forEach((registro) => {
    const opcion = document.createElement('option');
    opcion.value = String(registro.id);
    opcion.textContent = selector.dataset.etiqueta.split('+').map((campo) => registro[campo]).join(', ');
    selector.append(opcion);
  });

  const rellenar = () => {
    const registro = coleccion.find((candidato) => String(candidato.id) === selector.value);
    bloque.hidden = !registro;
    if (!registro) return;

    bloque.querySelectorAll('[name], [data-ruta]').forEach((campo) => {
      const valor = leer(registro, campo.dataset.ruta || campo.name);
      if (campo.type === 'file' || campo.type === 'password') return;
      if (campo.type === 'checkbox') campo.checked = Boolean(valor);
      else if (campo.type === 'radio') campo.checked = campo.value === String(valor);
      else if (valor !== undefined) campo.value = valor === null ? '' : valor;
    });
    /* textContent: los datos se escriben como texto, nunca como HTML */
    bloque.querySelectorAll('[data-dato]').forEach((hueco) => {
      const valor = leer(registro, hueco.dataset.dato);
      hueco.textContent = valor == null ? '' : valor;
    });
    bloque.querySelectorAll('.aviso').forEach((aviso) => { aviso.hidden = true; });
  };

  /* ?id=15 abre directamente ese registro, si existe */
  const pedido = new URLSearchParams(window.location.search).get('id');
  if (pedido && coleccion.some((registro) => String(registro.id) === pedido)) selector.value = pedido;

  selector.addEventListener('change', rellenar);
  rellenar();
}

/* ---------- 7. Elegir con tarjetas (en lugar de una lista desplegable) ----------
   Una lista desplegable solo enseña un texto («Plataforma de tijera 12 m,
   2019») y con dos máquinas parecidas es fácil equivocarse. Por eso, en las
   páginas de «Editar...», «Responder...» y «Cambiar estado», cada registro se
   enseña como una tarjeta con su foto (o un icono), su nombre, sus datos más
   reconocibles y su estado, y hay un buscador encima.

   El <select> sigue en la página, oculto: es el que guarda la elección, y la
   sección 6 rellena el formulario cuando cambia. Al pulsar una tarjeta se
   pone su valor en el <select>. Con una elegida, solo se ve esa tarjeta
   («Está editando: ...») y un botón para elegir otra. */

/* Crea un elemento con sus atributos y su texto (textContent: los datos
   nunca se interpretan como HTML). Igual que crear() de sitio.js, que el
   panel no carga. */
function nuevo(etiqueta, atributos = {}, texto = '') {
  const elemento = document.createElement(etiqueta);
  Object.entries(atributos).forEach(([nombre, valor]) => elemento.setAttribute(nombre, valor));
  if (texto !== '') elemento.textContent = texto;
  return elemento;
}

/* Estados: texto y color de la etiqueta (los mismos que en los listados) */
const ESTADOS_PANEL = {
  publicada: ['Publicada', 'verde'],
  borrador: ['Borrador', 'gris'],
  oculta: ['Oculta', 'gris'],
  vendida_alquilada: ['Vendida o alquilada', 'gris'],
  pendiente_hermagas: ['Pendiente de Hermagas', 'ambar'],
  pendiente_cliente: ['Pendiente del cliente', 'azul'],
  aceptado: ['Aceptado', 'verde'],
  cerrado_sin_acuerdo: ['Cerrado sin acuerdo', 'gris'],
  pagado: ['Pagado', 'azul'],
  en_preparacion: ['En preparación', 'ambar'],
  entregado: ['Entregado', 'verde'],
  reservado: ['Reservado', 'azul'],
  en_curso: ['En curso', 'ambar'],
  finalizado: ['Finalizado', 'gris']
};

const FOTOS_SERVICIO = { elevacion_operador: 'grua-con-operador.jpg', transporte: 'transporte.jpg', reparacion_montaje: 'taller.jpg' };

const importe = (valor) => new Intl.NumberFormat(LOCALE, { style: 'currency', currency: 'EUR' }).format(valor);
const fechaCorta = (iso) => (iso ? iso.split('-').reverse().join('/') : '');

/* Qué se enseña de cada colección. Cada función recibe un registro y devuelve
   { foto | icono | iniciales, titulo, lineas: [...], estado: clave de ESTADOS_PANEL } */
const FICHAS_ELEGIR = {
  maquinas: (m) => ({
    foto: m.foto,
    titulo: m.nombre,
    lineas: [
      [TIPOS_MAQUINA[m.tipo]?.singular, m.marca, m.anio].filter(Boolean).join(', '),
      m.precio_consultar ? 'Precio: consultar'
        : [m.precio_venta !== null && `Venta ${importe(m.precio_venta)}`,
           m.precio_alquiler_dia !== null && `Alquiler ${importe(m.precio_alquiler_dia)}/día`].filter(Boolean).join(' · ')
    ],
    estado: m.estado_publicacion,
    extra: m.destacada ? 'En Inicio' : ''
  }),
  servicios: (s) => ({
    foto: FOTOS_SERVICIO[s.tipo],
    titulo: s.nombre,
    lineas: [s.precio_consultar ? 'Precio: consultar' : `${importe(Number(s.tarifa))} por ${s.unidad_tarifa === 'dia' ? 'día' : s.unidad_tarifa}`],
    estado: s.estado_publicacion
  }),
  trabajos: (t) => ({
    foto: t.foto,
    titulo: t.titulo,
    lineas: [t.servicio, `${t.municipio}, ${t.anio}`],
    extra: t.visible_inicio ? 'En Inicio' : 'No sale en Inicio'
  }),
  clientes: (c) => ({
    iniciales: c.razon_social,
    titulo: c.razon_social,
    lineas: [c.contacto, `${c.cif} · ${c.login}`],
    extra: c.activo ? 'Activa' : 'Desactivada'
  }),
  presupuestos: (p) => ({
    icono: 'documento',
    titulo: `Solicitud ${p.numero}`,
    lineas: [p.empresa ? `${p.contacto}, ${p.empresa}` : p.contacto, `${p.fecha} · ${p.articulos} ${p.articulos === 1 ? 'artículo' : 'artículos'}`],
    estado: p.estado
  }),
  pedidos: (p) => ({
    icono: 'caja',
    titulo: `Pedido ${p.numero}`,
    lineas: [p.empresa ? `${p.contacto}, ${p.empresa}` : p.contacto, `${p.fecha} · ${p.importe}`],
    estado: p.estado
  }),
  alquileres: (a) => {
    const maquina = (typeof MAQUINAS !== 'undefined' ? MAQUINAS : []).find((m) => m.nombre === a.maquina);
    return {
      foto: maquina && maquina.foto,
      icono: 'calendario',
      titulo: a.maquina,
      lineas: [a.cliente, `${a.numero} · del ${fechaCorta(a.fecha_inicio)} al ${fechaCorta(a.fecha_fin)}`],
      estado: a.estado
    };
  }
};

function elegirConTarjetas(selector, coleccion) {
  const ficha = FICHAS_ELEGIR[selector.dataset.elegir];
  if (!ficha) return;   // colección sin tarjetas: se queda la lista desplegable

  const caja = selector.closest('.elegir');
  const campo = selector.closest('.campo');
  const etiqueta = caja.querySelector(`label[for="${selector.id}"]`);
  const ayuda = campo.querySelector('.campo__ayuda');

  /* La pregunta («¿Qué máquina quiere editar?») pasa a ser el título del grupo de tarjetas */
  const titulo = nuevo('h2', { class: 'elegir__titulo', id: 'elegir-titulo' }, etiqueta.textContent);
  campo.hidden = true;
  const buscador = nuevo('input', {
    class: 'campo__control elegir__buscar', type: 'search', placeholder: 'Buscar por nombre, número, cliente…',
    'aria-label': 'Buscar en la lista', 'aria-controls': 'elegir-tarjetas'
  });
  const tarjetas = nuevo('div', { class: 'elegir__tarjetas', id: 'elegir-tarjetas', role: 'group', 'aria-labelledby': 'elegir-titulo' });
  const vacio = nuevo('p', { class: 'texto-suave', hidden: '' }, 'No hay nada que coincida con la búsqueda.');
  const editando = nuevo('p', { class: 'elegir__editando', hidden: '' });
  const otra = nuevo('button', { class: 'boton boton--borde', type: 'button', hidden: '' }, 'Elegir otro');
  caja.append(titulo, buscador, editando, tarjetas, vacio, otra);
  if (ayuda) caja.append(nuevo('p', { class: 'campo__ayuda' }, ayuda.textContent));

  coleccion.forEach((registro) => {
    const datos = ficha(registro);
    const boton = nuevo('button', { class: 'tarjeta-elegir', type: 'button', 'aria-pressed': 'false', 'data-id': String(registro.id) });

    /* Foto, icono o iniciales: lo primero que se reconoce */
    const imagen = nuevo('span', { class: 'tarjeta-elegir__imagen', 'aria-hidden': 'true' });
    if (datos.foto) imagen.append(nuevo('img', { src: `../img/${datos.foto}`, alt: '', loading: 'lazy' }));
    else if (datos.iniciales) imagen.append(nuevo('span', { class: 'tarjeta-elegir__iniciales' }, datos.iniciales.split(/\s+/).slice(0, 2).map((p) => p[0]).join('')));
    else imagen.append(nuevo('span', { class: `icono icono-${datos.icono}` }));

    const texto = nuevo('span', { class: 'tarjeta-elegir__texto' });
    texto.append(nuevo('strong', {}, datos.titulo));
    datos.lineas.filter(Boolean).forEach((linea) => texto.append(nuevo('small', {}, linea)));

    const etiquetas = nuevo('span', { class: 'tarjeta-elegir__etiquetas' });
    if (datos.estado && ESTADOS_PANEL[datos.estado]) {
      const [nombre, color] = ESTADOS_PANEL[datos.estado];
      etiquetas.append(nuevo('span', { class: `etiqueta etiqueta--${color}` }, nombre));
    }
    if (datos.extra) etiquetas.append(nuevo('span', { class: 'etiqueta' }, datos.extra));

    const marca = nuevo('span', { class: 'tarjeta-elegir__marca', 'aria-hidden': 'true' });
    marca.append(nuevo('span', { class: 'icono icono-check' }));
    boton.append(imagen, texto, etiquetas, marca);
    boton.addEventListener('click', () => {
      selector.value = String(registro.id);
      selector.dispatchEvent(new Event('change'));   // la sección 6 rellena el formulario
      mostrar();
      document.querySelector('[data-elegido]').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    tarjetas.append(boton);
  });

  const todas = [...tarjetas.children];

  /* Con uno elegido se ve solo su tarjeta; sin elegir, todas (filtradas por el buscador) */
  function mostrar(verTodas = false) {
    const elegida = todas.find((boton) => boton.dataset.id === selector.value);
    const buscado = sinAcentos(buscador.value.trim());
    let visibles = 0;
    todas.forEach((boton) => {
      boton.setAttribute('aria-pressed', String(boton === elegida));
      const coincide = sinAcentos(boton.textContent).includes(buscado);
      boton.hidden = elegida && !verTodas ? boton !== elegida : !coincide;
      if (!boton.hidden) visibles += 1;
    });
    const soloUna = Boolean(elegida) && !verTodas;
    buscador.hidden = soloUna;
    otra.hidden = !soloUna;
    editando.hidden = !soloUna;
    editando.textContent = soloUna ? `Está cambiando: ${elegida.querySelector('strong').textContent}` : '';
    vacio.hidden = visibles > 0 || soloUna;
  }

  buscador.addEventListener('input', () => mostrar(true));
  otra.addEventListener('click', () => {
    mostrar(true);
    buscador.focus();
  });
  mostrar();
}

/* Se llama aquí, al final, y no en la sección 6: las tablas de arriba
   (const) no existen hasta que se ejecuta su línea. */
if (selector) {
  elegirConTarjetas(selector, selector.dataset.elegir === 'maquinas' ? MAQUINAS : DATOS_PANEL[selector.dataset.elegir]);
}
