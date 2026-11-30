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
