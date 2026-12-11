<?php
/* Página: cliente/pedidos.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/cliente.php';
$pedidos = pedidos_cliente(requerir_rol('cliente', '../acceso.php')['id']);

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
<?php foreach ($pedidos as $p): ?>
              <tr data-situacion="<?= $p['estado'] === 'entregado' ? 'finalizado' : 'en_curso' ?>"><td><strong><?= e(numero($p['id'])) ?></strong></td><td><?= e(fecha($p['creado_en'])) ?></td><td><strong><a href="pedido.php?id=<?= (int) $p['id'] ?>"><?= e(resumen_articulos($p['lineas'])) ?></a></strong><small><?= e($p['lineas'][0]['detalle'] ?? '') ?></small></td><td><?= e(origen_pedido($p)) ?></td><td class="tabla__numero"><?= e(euros($p['importe'])) ?></td><td><?= etiqueta_cliente($p['estado']) ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden><?= t('No hay nada con esos filtros.') ?></p>
        <p class="listado__pie"><span><?= t('Mostrando') ?> <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
