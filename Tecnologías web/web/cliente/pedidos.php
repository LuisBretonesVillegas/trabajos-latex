<?php
/* Página: cliente/pedidos.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Mis pedidos y alquileres | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-cliente',
  'pagina'      => 'pedidos',
  'seccion'     => 'pedidos',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <div class="panel__cabecera"><h1>Mis pedidos y alquileres</h1></div>
        <p class="panel__entrada">Sus compras y alquileres, en curso y finalizados. Pulse en uno para ver el detalle.</p>
        <div class="barra-filtros">
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-situacion">Mostrar</label>
            <select class="campo__control" id="filtro-situacion" data-filtra="situacion"><option value="">Todos</option><option value="en_curso">En curso</option><option value="finalizado">Finalizados</option></select>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-q">Buscar</label>
            <input class="campo__control" id="filtro-q" type="search" maxlength="60" placeholder="Artículo o número" data-filtra="q">
          </div>
        </div>
        <h2 class="solo-lectores" id="titulo-listado">Pedidos y alquileres</h2>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-listado">
          <table class="tabla" data-tabla-filtrable>
            <thead><tr><th scope="col">N.º</th><th scope="col">Fecha</th><th scope="col">Artículos</th><th scope="col">Origen</th><th scope="col" class="tabla__numero">Importe</th><th scope="col">Estado</th></tr></thead>
            <tbody>
              <tr data-situacion="en_curso"><td><strong>0008</strong></td><td>05/11/2026</td><td><strong><a href="pedido.php">Plataforma de tijera 12 m</a></strong><small>Alquiler, 5 días</small></td><td>Compra online</td><td class="tabla__numero">1.349,15 €</td><td><span class="etiqueta etiqueta--ambar">En preparación</span></td></tr>
              <tr data-situacion="finalizado"><td><strong>0005</strong></td><td>16/10/2026</td><td><strong><a href="pedido.php">Transporte de maquinaria</a></strong><small>Almería → Huércal-Overa</small></td><td>Presupuesto 0009</td><td class="tabla__numero">380,00 €</td><td><span class="etiqueta etiqueta--verde">Entregado</span></td></tr>
              <tr data-situacion="finalizado"><td><strong>0003</strong></td><td>20/09/2026</td><td><strong><a href="pedido.php">Manipulador telescópico 14 m</a></strong><small>Alquiler, 30 días</small></td><td>Compra online</td><td class="tabla__numero">2.100,00 €</td><td><span class="etiqueta etiqueta--verde">Entregado</span></td></tr>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden>No hay nada con esos filtros.</p>
        <p class="listado__pie"><span>Mostrando <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
