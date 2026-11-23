<?php
/* Página: admin/pedidos.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Seguimiento de pedidos | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'pedidos',
  'seccion'     => 'pedidos',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <div class="panel__cabecera"><h1>Seguimiento de pedidos</h1></div>
        <p class="panel__entrada">Pedidos pagados. Listado de consulta: para avanzar un pedido use «Cambiar estado de pedidos».</p>
        <p class="panel__operaciones"><span class="texto-suave">Operaciones:</span> <a class="boton boton--naranja" href="pedidos-estado.php">Cambiar estado de pedidos</a></p>
        <div class="barra-filtros">
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-estado">Estado</label>
            <select class="campo__control" id="filtro-estado" data-filtra="estado"><option value="">Todos los estados</option><option value="pagado">Pagado</option><option value="en_preparacion">En preparación</option><option value="entregado">Entregado</option></select>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-q">Buscar</label>
            <input class="campo__control" id="filtro-q" type="search" maxlength="60" placeholder="Nombre o empresa" data-filtra="q">
          </div>
        </div>
        <h2 class="solo-lectores" id="titulo-listado">Pedidos</h2>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-listado">
          <table class="tabla" data-tabla-filtrable>
            <thead><tr><th scope="col">N.º</th><th scope="col">Fecha</th><th scope="col">Cliente</th><th scope="col">Origen</th><th scope="col" class="tabla__numero">Importe</th><th scope="col">Estado</th></tr></thead>
            <tbody>
              <tr data-estado="pagado"><td><strong>0008</strong></td><td>05/11/2026</td><td><strong>María López Ruiz</strong><small>Construcciones Almanzora SL</small></td><td>Compra online</td><td class="tabla__numero">1.349,15 €</td><td><span class="etiqueta etiqueta--azul">Pagado</span></td></tr>
              <tr data-estado="en_preparacion"><td><strong>0007</strong></td><td>02/11/2026</td><td><strong>José Martín</strong><small>Autónomo</small></td><td>Presupuesto 0012</td><td class="tabla__numero">4.598,00 €</td><td><span class="etiqueta etiqueta--ambar">En preparación</span></td></tr>
              <tr data-estado="entregado"><td><strong>0006</strong></td><td>27/10/2026</td><td><strong>Antonio Gómez</strong><small>Reformas Indalo SL</small></td><td>Compra online</td><td class="tabla__numero">574,75 €</td><td><span class="etiqueta etiqueta--verde">Entregado</span></td></tr>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden>No hay nada con esos filtros.</p>
        <p class="listado__pie"><span>Mostrando <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
