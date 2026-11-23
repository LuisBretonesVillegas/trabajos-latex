<?php
/* Página: cliente/index.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Mi área de cliente | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-cliente',
  'pagina'      => 'panel',
  'seccion'     => 'panel',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="antetitulo"><time id="fecha-hoy"></time></p>
        <h1>Hola, María</h1>
        <p class="panel__entrada">Sus presupuestos, pedidos y alquileres, de un vistazo.</p>

        <div class="contadores">
          <div class="contador contador--pendiente">
            <span class="contador__numero">1</span>
            <span class="contador__icono"><span class="icono icono-documento" aria-hidden="true"></span></span>
            <p class="contador__texto">Presupuesto por responder</p>
            <a class="enlace-flecha" href="presupuesto.php">Ver presupuesto <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador">
            <span class="contador__numero">3</span>
            <span class="contador__icono"><span class="icono icono-euro" aria-hidden="true"></span></span>
            <p class="contador__texto">Presupuestos pedidos este año</p>
            <a class="enlace-flecha" href="presupuestos.php">Ver presupuestos <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador contador--pendiente">
            <span class="contador__numero">1</span>
            <span class="contador__icono"><span class="icono icono-camion" aria-hidden="true"></span></span>
            <p class="contador__texto">Pedido en preparación</p>
            <a class="enlace-flecha" href="pedidos.php?situacion=en_curso">Ver pedidos <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador">
            <span class="contador__numero">1</span>
            <span class="contador__icono"><span class="icono icono-caja" aria-hidden="true"></span></span>
            <p class="contador__texto">Alquiler en curso</p>
            <a class="enlace-flecha" href="pedidos.php?situacion=en_curso">Ver alquileres <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        </div>

        <section class="caja" aria-labelledby="titulo-presupuestos">
          <div class="caja__cabecera">
            <h2 id="titulo-presupuestos">Mis últimos presupuestos</h2>
            <a class="enlace-flecha" href="presupuestos.php">Ver todos <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-presupuestos">
          <table class="tabla">
            <thead><tr><th scope="col">N.º</th><th scope="col">Fecha</th><th scope="col">Artículos</th><th scope="col" class="tabla__numero">Total</th><th scope="col">Estado</th></tr></thead>
            <tbody>
              <tr data-estado="pendiente_cliente"><td><strong>0015</strong></td><td>05/11/2026</td><td><strong><a href="presupuesto.php">Plataforma, elevación y grúa</a></strong><small>3 artículos</small></td><td class="tabla__numero">4.011,15 €</td><td><span class="etiqueta etiqueta--ambar">Pendiente de su respuesta</span></td></tr>
              <tr data-estado="aceptado"><td><strong>0009</strong></td><td>15/10/2026</td><td><strong><a href="presupuesto.php">Transporte de maquinaria</a></strong><small>Almería → Huércal-Overa</small></td><td class="tabla__numero">380,00 €</td><td><span class="etiqueta etiqueta--verde">Aceptado</span></td></tr>
              <tr data-estado="cerrado_sin_acuerdo"><td><strong>0006</strong></td><td>02/10/2026</td><td><strong><a href="presupuesto.php">Reparación de manipulador</a></strong><small>En el taller de Hermagas</small></td><td class="tabla__numero">Consultar</td><td><span class="etiqueta etiqueta--gris">Cerrado sin acuerdo</span></td></tr>
            </tbody>
          </table>
        </div>
        </section>

        <section class="caja" aria-labelledby="titulo-pedidos">
          <div class="caja__cabecera">
            <h2 id="titulo-pedidos">Mis pedidos y alquileres</h2>
            <a class="enlace-flecha" href="pedidos.php">Ver todos <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-pedidos">
          <table class="tabla">
            <thead><tr><th scope="col">N.º</th><th scope="col">Fecha</th><th scope="col">Artículos</th><th scope="col">Origen</th><th scope="col" class="tabla__numero">Importe</th><th scope="col">Estado</th></tr></thead>
            <tbody>
              <tr data-situacion="en_curso"><td><strong>0008</strong></td><td>05/11/2026</td><td><strong><a href="pedido.php">Plataforma de tijera 12 m</a></strong><small>Alquiler, 5 días</small></td><td>Compra online</td><td class="tabla__numero">1.349,15 €</td><td><span class="etiqueta etiqueta--ambar">En preparación</span></td></tr>
              <tr data-situacion="finalizado"><td><strong>0005</strong></td><td>16/10/2026</td><td><strong><a href="pedido.php">Transporte de maquinaria</a></strong><small>Almería → Huércal-Overa</small></td><td>Presupuesto 0009</td><td class="tabla__numero">380,00 €</td><td><span class="etiqueta etiqueta--verde">Entregado</span></td></tr>
              <tr data-situacion="finalizado"><td><strong>0003</strong></td><td>20/09/2026</td><td><strong><a href="pedido.php">Manipulador telescópico 14 m</a></strong><small>Alquiler, 30 días</small></td><td>Compra online</td><td class="tabla__numero">2.100,00 €</td><td><span class="etiqueta etiqueta--verde">Entregado</span></td></tr>
            </tbody>
          </table>
        </div>
        </section>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
