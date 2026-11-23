<?php
/* Página: admin/index.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Panel de administración | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'panel',
  'seccion'     => 'panel',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="antetitulo"><time id="fecha-hoy"></time></p>
        <h1>Panel de administración</h1>
        <p class="panel__entrada">Lo que tiene pendiente hoy, de un vistazo.</p>

        <div class="contadores">
          <div class="contador contador--pendiente">
            <span class="contador__numero">2</span>
            <span class="contador__icono"><span class="icono icono-documento" aria-hidden="true"></span></span>
            <p class="contador__texto">Presupuestos pendientes de Hermagas</p>
            <a class="enlace-flecha" href="presupuestos-responder.php">Responder <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador">
            <span class="contador__numero">14</span>
            <span class="contador__icono"><span class="icono icono-euro" aria-hidden="true"></span></span>
            <p class="contador__texto">Presupuestos solicitados este mes</p>
            <a class="enlace-flecha" href="presupuestos.php">Ver presupuestos <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador contador--pendiente">
            <span class="contador__numero">1</span>
            <span class="contador__icono"><span class="icono icono-camion" aria-hidden="true"></span></span>
            <p class="contador__texto">Pedidos nuevos, pendientes de preparar</p>
            <a class="enlace-flecha" href="pedidos-estado.php">Preparar <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador">
            <span class="contador__numero">12</span>
            <span class="contador__icono"><span class="icono icono-caja" aria-hidden="true"></span></span>
            <p class="contador__texto">Máquinas publicadas</p>
            <a class="enlace-flecha" href="catalogo.php">Ver catálogo <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        </div>

        <section class="caja" aria-labelledby="titulo-presupuestos">
          <div class="caja__cabecera">
            <h2 id="titulo-presupuestos">Últimos presupuestos</h2>
            <a class="enlace-flecha" href="presupuestos.php">Ver todos <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-presupuestos">
          <table class="tabla">
            <thead><tr><th scope="col">N.º</th><th scope="col">Fecha</th><th scope="col">Nombre y empresa</th><th scope="col">Artículos</th><th scope="col">Estado</th></tr></thead>
            <tbody>
              <tr data-estado="pendiente_hermagas"><td><strong>0015</strong></td><td>05/11/2026</td><td><strong>María López Ruiz</strong><small>Construcciones Almanzora SL</small></td><td>3</td><td><span class="etiqueta etiqueta--ambar">Pendiente de Hermagas</span></td></tr>
              <tr data-estado="pendiente_hermagas"><td><strong>0014</strong></td><td>04/11/2026</td><td><strong>Antonio Gómez</strong><small>Reformas Indalo SL</small></td><td>1</td><td><span class="etiqueta etiqueta--ambar">Pendiente de Hermagas</span></td></tr>
              <tr data-estado="pendiente_cliente"><td><strong>0013</strong></td><td>03/11/2026</td><td><strong>Carmen Ruiz Sola</strong><small>Obras Cabo de Gata SL</small></td><td>2</td><td><span class="etiqueta etiqueta--azul">Pendiente del cliente</span></td></tr>
              <tr data-estado="aceptado"><td><strong>0012</strong></td><td>30/10/2026</td><td><strong>José Martín</strong><small>Autónomo</small></td><td>1</td><td><span class="etiqueta etiqueta--verde">Aceptado</span></td></tr>
              <tr data-estado="cerrado_sin_acuerdo"><td><strong>0011</strong></td><td>28/10/2026</td><td><strong>Francisco Pérez</strong><small>Transportes del Andarax SL</small></td><td>2</td><td><span class="etiqueta etiqueta--gris">Cerrado sin acuerdo</span></td></tr>
            </tbody>
          </table>
        </div>
        </section>

        <section class="caja" aria-labelledby="titulo-pedidos">
          <div class="caja__cabecera">
            <h2 id="titulo-pedidos">Últimos pedidos</h2>
            <a class="enlace-flecha" href="pedidos.php">Ver todos <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-pedidos">
          <table class="tabla">
            <thead><tr><th scope="col">N.º</th><th scope="col">Fecha</th><th scope="col">Cliente</th><th scope="col">Origen</th><th scope="col" class="tabla__numero">Importe</th><th scope="col">Estado</th></tr></thead>
            <tbody>
              <tr data-estado="pagado"><td><strong>0008</strong></td><td>05/11/2026</td><td><strong>María López Ruiz</strong><small>Construcciones Almanzora SL</small></td><td>Compra online</td><td class="tabla__numero">1.349,15 €</td><td><span class="etiqueta etiqueta--azul">Pagado</span></td></tr>
              <tr data-estado="en_preparacion"><td><strong>0007</strong></td><td>02/11/2026</td><td><strong>José Martín</strong><small>Autónomo</small></td><td>Presupuesto 0012</td><td class="tabla__numero">4.598,00 €</td><td><span class="etiqueta etiqueta--ambar">En preparación</span></td></tr>
              <tr data-estado="entregado"><td><strong>0006</strong></td><td>27/10/2026</td><td><strong>Antonio Gómez</strong><small>Reformas Indalo SL</small></td><td>Compra online</td><td class="tabla__numero">574,75 €</td><td><span class="etiqueta etiqueta--verde">Entregado</span></td></tr>
            </tbody>
          </table>
        </div>
        </section>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
