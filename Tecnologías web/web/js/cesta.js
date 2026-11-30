/* =====================================================================
   Hermagas SL · Cesta (4), paso 1
   Desde el 23/11/2026 la cesta la escribe el servidor (cesta.php, con los
   artículos de la sesión y sus precios calculados) y «Quitar» es un
   formulario que va al servidor. Este guion solo repasa el resumen y los
   botones con lo que hay en la página (data-importe de cada artículo), para
   que la regla de abajo se cumpla igual en el navegador que en el servidor.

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
  const n = articulos.length;
  const cuantos = t(n === 1 ? '1 artículo' : '{n} artículos', { n });

  document.getElementById('cesta-cuenta').textContent = cuantos;
  document.getElementById('resumen-articulos').textContent = t('Artículos ({n})', { n });
  document.getElementById('resumen-importe').textContent = euros(total);
  document.getElementById('resumen-total').textContent = euros(total);

  /* Línea, nota y aviso del artículo a consultar */
  const hayConsultar = aConsultar.length > 0;
  document.getElementById('resumen-consultar').hidden = !hayConsultar;
  document.getElementById('aviso-consultar').hidden = !hayConsultar;
  document.getElementById('resumen-nota').textContent = hayConsultar
    ? t(aConsultar.length === 1 ? 'IVA incluido. Más 1 artículo con precio a consultar.' : 'IVA incluido. Más {n} artículos con precio a consultar.', { n: aConsultar.length })
    : t('IVA incluido.');

  /* Botones según el contenido de la cesta */
  document.getElementById('boton-comprar').hidden = hayConsultar || articulos.length === 0;
  document.getElementById('boton-presupuesto').hidden = articulos.length === 0;
  document.getElementById('boton-presupuesto').classList.toggle('boton--naranja', hayConsultar);
  document.getElementById('boton-presupuesto').classList.toggle('boton--borde', !hayConsultar);

  /* Cesta vacía */
  document.getElementById('cesta-llena').hidden = articulos.length === 0;
  document.getElementById('cesta-vacia').hidden = articulos.length > 0;
}

actualizarCesta();
