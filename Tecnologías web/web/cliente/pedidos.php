<?php
/* Página: cliente/pedidos.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => t('Mis pedidos y alquileres | Hermagas SL'),
  'descripcion' => '',
  'marco'       => 'panel-cliente',
  'pagina'      => 'pedidos',
  'seccion'     => 'pedidos',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <div class="panel__cabecera"><h1><?= t('Mis pedidos y alquileres') ?></h1></div>
        <p class="panel__entrada"><?= t('Sus compras y alquileres, en curso y finalizados. Pulse en uno para ver el detalle.') ?></p>
        <div class="barra-filtros">
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-situacion"><?= t('Mostrar') ?></label>
            <select class="campo__control" id="filtro-situacion" data-filtra="situacion"><option value=""><?= t('Todos') ?></option><option value="en_curso"><?= t('En curso') ?></option><option value="finalizado"><?= t('Finalizados') ?></option></select>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-q"><?= t('Buscar') ?></label>
            <input class="campo__control" id="filtro-q" type="search" maxlength="60" placeholder="<?= t('Artículo o número') ?>" data-filtra="q">
          </div>
        </div>
        <h2 class="solo-lectores" id="titulo-listado"><?= t('Pedidos y alquileres') ?></h2>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-listado">
          <table class="tabla" data-tabla-filtrable>
            <thead><tr><th scope="col">N.º</th><th scope="col"><?= t('Fecha') ?></th><th scope="col"><?= t('Artículos') ?></th><th scope="col"><?= t('Origen') ?></th><th scope="col" class="tabla__numero"><?= t('Importe') ?></th><th scope="col"><?= t('Estado') ?></th></tr></thead>
            <tbody>
              <tr data-situacion="en_curso"><td><strong>0008</strong></td><td>05/11/2026</td><td><strong><a href="pedido.php"><?= t('Plataforma de tijera 12 m') ?></a></strong><small><?= t('Alquiler, 5 días') ?></small></td><td><?= t('Compra online') ?></td><td class="tabla__numero">1.349,15 €</td><td><span class="etiqueta etiqueta--ambar"><?= t('En preparación') ?></span></td></tr>
              <tr data-situacion="finalizado"><td><strong>0005</strong></td><td>16/10/2026</td><td><strong><a href="pedido.php"><?= t('Transporte de maquinaria') ?></a></strong><small><?= t('Almería → Huércal-Overa') ?></small></td><td><?= t('Presupuesto 0009') ?></td><td class="tabla__numero">380,00 €</td><td><span class="etiqueta etiqueta--verde"><?= t('Entregado') ?></span></td></tr>
              <tr data-situacion="finalizado"><td><strong>0003</strong></td><td>20/09/2026</td><td><strong><a href="pedido.php"><?= t('Manipulador telescópico 14 m') ?></a></strong><small><?= t('Alquiler, 30 días') ?></small></td><td><?= t('Compra online') ?></td><td class="tabla__numero">2.100,00 €</td><td><span class="etiqueta etiqueta--verde"><?= t('Entregado') ?></span></td></tr>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden><?= t('No hay nada con esos filtros.') ?></p>
        <p class="listado__pie"><span><?= t('Mostrando') ?> <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
