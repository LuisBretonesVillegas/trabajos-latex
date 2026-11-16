/* =====================================================================
   Hermagas SL · Inicio
   Rellena el carrusel de «Máquinas destacadas» con las máquinas que el
   administrador ha marcado como destacadas (información que cambia con
   el tiempo) y mueve el carrusel con los botones.
   ===================================================================== */

'use strict';

const carrusel = document.getElementById('destacadas');

maquinasPublicadas()
  .filter((maquina) => maquina.destacada)
  .forEach((maquina) => carrusel.append(tarjetaMaquina(maquina)));

/* Cada botón desplaza el carrusel el ancho de una tarjeta */
function moverCarrusel(sentido) {
  const tarjeta = carrusel.firstElementChild;
  if (!tarjeta) return;
  const paso = tarjeta.getBoundingClientRect().width + 24;   // 24 px de separación
  carrusel.scrollBy({ left: sentido * paso, behavior: 'smooth' });
}

document.getElementById('destacadas-anterior').addEventListener('click', () => moverCarrusel(-1));
document.getElementById('destacadas-siguiente').addEventListener('click', () => moverCarrusel(1));
