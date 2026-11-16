/* =====================================================================
   Hermagas SL · Cesta (4), paso 1
   La cesta todavía no funciona de verdad: sus artículos son un ejemplo
   escrito en el HTML. Este guion solo hace lo que se puede hacer sin
   servidor: quitar artículos de la página, recalcular el resumen y
   cambiar los botones según lo que quede.

   Regla del diseño: si queda algún artículo con «Precio: consultar», no
   se puede comprar, solo solicitar presupuesto. Si todos tienen precio,
   se puede comprar o pedir presupuesto.
   ===================================================================== */

'use strict';

const listaArticulos = document.getElementById('articulos');

function actualizarCesta() {
  const articulos = [...listaArticulos.querySelectorAll('.articulo')];
  const conPrecio = articulos.filter((articulo) => articulo.dataset.importe !== '');
  const aConsultar = articulos.filter((articulo) => articulo.dataset.importe === '');
  const total = conPrecio.reduce((suma, articulo) => suma + Number(articulo.dataset.importe), 0);
  const cuantos = `${articulos.length} ${articulos.length === 1 ? 'artículo' : 'artículos'}`;

  document.getElementById('cesta-cuenta').textContent = cuantos;
  document.getElementById('resumen-articulos').textContent = `Artículos (${articulos.length})`;
  document.getElementById('resumen-importe').textContent = euros(total);
  document.getElementById('resumen-total').textContent = euros(total);

  /* Línea, nota y aviso del artículo a consultar */
  const hayConsultar = aConsultar.length > 0;
  document.getElementById('resumen-consultar').hidden = !hayConsultar;
  document.getElementById('aviso-consultar').hidden = !hayConsultar;
  document.getElementById('resumen-nota').textContent = hayConsultar
    ? `IVA incluido. Más ${aConsultar.length} artículo${aConsultar.length === 1 ? '' : 's'} con precio a consultar.`
    : 'IVA incluido.';

  /* Botones según el contenido de la cesta */
  document.getElementById('boton-comprar').hidden = hayConsultar || articulos.length === 0;
  document.getElementById('boton-presupuesto').hidden = articulos.length === 0;
  document.getElementById('boton-presupuesto').classList.toggle('boton--naranja', hayConsultar);
  document.getElementById('boton-presupuesto').classList.toggle('boton--borde', !hayConsultar);

  /* Cesta vacía */
  document.getElementById('cesta-llena').hidden = articulos.length === 0;
  document.getElementById('cesta-vacia').hidden = articulos.length > 0;
}

listaArticulos.addEventListener('click', (evento) => {
  const boton = evento.target.closest('[data-quitar]');
  if (!boton) return;
  boton.closest('.articulo').remove();
  actualizarCesta();
});

actualizarCesta();
