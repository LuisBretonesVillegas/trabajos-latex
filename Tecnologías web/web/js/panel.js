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

/* ---------- 6. Elegir un registro y rellenar su formulario (AJAX) ---------- */
/* <select data-elegir="clientes"> se llena con la lista de esa colección,
   que se pide al servidor (admin/api.php) con fetch(): es AJAX, la página
   no se recarga. Al elegir uno, se pide ese registro en JSON, se enseñan
   los bloques [data-elegido] (el formulario y el de eliminar) y se
   rellenan sus campos (por su name o su data-ruta) y sus textos (data-dato).
   Los campos <input type="hidden" name="id"> reciben el número del
   registro: así el servidor sabe cuál guardar o borrar. */

const selector = document.querySelector('[data-elegir]');
if (selector) {
  const bloques = [...document.querySelectorAll('[data-elegido]')];
  const api = (parametros) => `api.php?${new URLSearchParams(parametros)}`;
  const leer = (registro, ruta) => ruta.split('.').reduce((valor, clave) => (valor == null ? valor : valor[clave]), registro);

  /* Pide un JSON al servidor; si algo falla, lanza un error con el motivo */
  const pedirJson = async (direccion) => {
    const respuesta = await fetch(direccion, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
    if (!respuesta.ok) throw new Error(`El servidor ha respondido ${respuesta.status}`);
    return respuesta.json();
  };

  const avisarFallo = () => {
    const aviso = document.querySelector('[data-elegido] .aviso');
    if (!aviso) return;
    aviso.classList.add('aviso--error');
    aviso.textContent = t('No se han podido cargar los datos. Recargue la página.');
    aviso.hidden = false;
  };

  /* Fotos actuales del registro, si el formulario tiene dónde enseñarlas */
  const pintarFotos = (registro) => {
    const hueco = document.querySelector('[data-fotos]');
    if (!hueco) return;
    hueco.replaceChildren();
    (registro.fotos || []).forEach((ruta, posicion) => {
      const foto = Object.assign(document.createElement('img'), {
        src: `../${ruta}`, alt: posicion === 0 ? 'Foto principal' : `Foto ${posicion + 1}`, width: 960, height: 640
      });
      hueco.append(foto);
    });
    hueco.hidden = hueco.children.length === 0;
  };

  const rellenar = (registro) => {
    bloques.forEach((bloque) => {
      bloque.hidden = !registro;
      if (!registro) return;
      bloque.querySelectorAll('[name], [data-ruta]').forEach((campo) => {
        if (campo.type === 'file' || campo.type === 'password' || campo.name === 'token' || campo.name === 'accion' || campo.name === 'web') return;
        const valor = leer(registro, campo.dataset.ruta || campo.name);
        if (campo.type === 'checkbox') campo.checked = campo.dataset.ruta || campo.name in registro ? Boolean(valor) : false;
        else if (campo.type === 'radio') campo.checked = campo.value === String(valor);
        else campo.value = valor == null ? '' : valor;
      });
      /* textContent: los datos se escriben como texto, nunca como HTML */
      bloque.querySelectorAll('[data-dato]').forEach((hueco) => {
        const valor = leer(registro, hueco.dataset.dato);
        hueco.textContent = valor == null ? '' : valor;
      });
      /* Botones de contacto del cliente: data-enlace="tel|telefono" */
      bloque.querySelectorAll('[data-enlace]').forEach((enlace) => {
        const [tipo, ruta] = enlace.dataset.enlace.split('|');
        const valor = String(leer(registro, ruta) || '');
        const cifras = valor.replace(/\D/g, '');
        enlace.href = { tel: `tel:+34${cifras}`, whatsapp: `https://wa.me/34${cifras}`, correo: `mailto:${encodeURIComponent(valor)}` }[tipo];
      });
      bloque.querySelectorAll('.aviso').forEach((aviso) => { aviso.hidden = true; });
    });
    if (registro) pintarFotos(registro);
  };

  let primeraVez = true;
  const elegir = async () => {
    if (selector.value === '') { rellenar(null); return; }
    try {
      rellenar(await pedirJson(api({ coleccion: selector.dataset.elegir, id: selector.value })));
      /* Al abrir la página, la respuesta del servidor se vuelve a poner encima
         de los datos cargados: si rechazó el formulario, lo que se había
         escrito y sus errores; si se guardó, el aviso «Guardado» */
      if (primeraVez && window.RESPUESTA_SERVIDOR && typeof aplicarRespuestaServidor === 'function') {
        aplicarRespuestaServidor(window.RESPUESTA_SERVIDOR);
      }
    } catch (error) {
      avisarFallo();
    }
    primeraVez = false;
  };

  (async () => {
    try {
      const lista = await pedirJson(api({ coleccion: selector.dataset.elegir }));
      lista.forEach((registro) => {
        selector.append(new Option(registro.etiqueta, String(registro.id)));
      });
    } catch (error) {
      bloques.forEach((bloque) => { bloque.hidden = false; });
      avisarFallo();
      return;
    }
    /* Registro que se abre al entrar: el de ?id=15 en la dirección, o el que
       se estaba editando si el servidor ha rechazado el formulario */
    const rechazado = window.RESPUESTA_SERVIDOR && window.RESPUESTA_SERVIDOR.valores && window.RESPUESTA_SERVIDOR.valores.id;
    const pedido = String(rechazado || new URLSearchParams(window.location.search).get('id') || '');
    if ([...selector.options].some((opcion) => opcion.value === pedido && pedido !== '')) selector.value = pedido;
    selector.addEventListener('change', elegir);
    elegir();
  })();
}
