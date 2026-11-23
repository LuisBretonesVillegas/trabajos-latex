/* =====================================================================
   OJO: FICHERO SIN USO. Ninguna página lo carga desde el 16/11/2026:
   lo sustituyó js/panel.js, que hace lo mismo para los dos paneles
   (Administrador y Cliente) y además marca la opción actual del menú,
   filtra los listados y rellena los formularios de «Editar...».
   Se deja por si hace falta consultarlo; se puede borrar.
   =====================================================================
   Hermagas SL · Panel de administración
   1. Menú lateral: cada nivel se despliega y se recoge con su botón, y el
      navegador recuerda cómo lo dejó el administrador.
   2. En móvil el menú lateral es una capa que se abre con un botón.
   3. Fecha de hoy en la cabecera del panel.
   ===================================================================== */

'use strict';

/* ---------- 1. Niveles desplegables ---------- */
/* Un botón con data-desplegar controla la lista cuyo id está en su
   aria-controls. aria-expanded dice al lector de pantalla (y al CSS, que
   gira la flecha) si la lista está abierta. */

const CLAVE_MENU = 'hermagas-menu-admin';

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

/* ---------- 2. Menú lateral como capa en móvil ---------- */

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

/* ---------- 3. Fecha de hoy ---------- */

const fecha = document.getElementById('fecha-hoy');
if (fecha) {
  const hoy = new Date();
  fecha.textContent = new Intl.DateTimeFormat('es-ES', { dateStyle: 'full' }).format(hoy);
  fecha.dateTime = hoy.toISOString().slice(0, 10);
}
