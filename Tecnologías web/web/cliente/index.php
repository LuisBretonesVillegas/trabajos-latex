<?php
/* Página: cliente/index.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/cliente.php';
$yo = requerir_rol('cliente', '../acceso.php');
$n = contadores_cliente($yo['id']);
$presupuestos = array_slice(presupuestos_cliente($yo['id']), 0, 3);
$pedidos = array_slice(pedidos_cliente($yo['id']), 0, 3);
$contacto = consultar_una('SELECT contacto FROM clientes WHERE id = ?', [$yo['id']])['contacto'];

$pagina = [
  'titulo'      => t('Mi área de cliente | Hermagas SL'),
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
        <h1><?= e(t('Hola, {nombre}', ['nombre' => strtok($contacto, ' ')])) ?></h1>
        <p class="panel__entrada"><?= t('Sus presupuestos, pedidos y alquileres, de un vistazo.') ?></p>

        <div class="contadores">
          <div class="contador contador--pendiente">
            <span class="contador__numero"><?= $n['por_responder'] ?></span>
            <span class="contador__icono"><span class="icono icono-documento" aria-hidden="true"></span></span>
            <p class="contador__texto"><?= t('Presupuesto por responder') ?></p>
            <a class="enlace-flecha" href="presupuestos.php?estado=pendiente_cliente"><?= t('Ver presupuesto') ?> <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador">
            <span class="contador__numero"><?= $n['presupuestos_anio'] ?></span>
            <span class="contador__icono"><span class="icono icono-euro" aria-hidden="true"></span></span>
            <p class="contador__texto"><?= t('Presupuestos pedidos este año') ?></p>
            <a class="enlace-flecha" href="presupuestos.php"><?= t('Ver presupuestos') ?> <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador contador--pendiente">
            <span class="contador__numero"><?= $n['pedidos_en_curso'] ?></span>
            <span class="contador__icono"><span class="icono icono-camion" aria-hidden="true"></span></span>
            <p class="contador__texto"><?= t('Pedido en preparación') ?></p>
            <a class="enlace-flecha" href="pedidos.php?situacion=en_curso"><?= t('Ver pedidos') ?> <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador">
            <span class="contador__numero"><?= $n['alquileres_en_curso'] ?></span>
            <span class="contador__icono"><span class="icono icono-caja" aria-hidden="true"></span></span>
            <p class="contador__texto"><?= t('Alquiler en curso') ?></p>
            <a class="enlace-flecha" href="pedidos.php?situacion=en_curso"><?= t('Ver alquileres') ?> <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        </div>

        <section class="caja" aria-labelledby="titulo-presupuestos">
          <div class="caja__cabecera">
            <h2 id="titulo-presupuestos"><?= t('Mis últimos presupuestos') ?></h2>
            <a class="enlace-flecha" href="presupuestos.php"><?= t('Ver todos') ?> <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-presupuestos">
          <table class="tabla">
            <thead><tr><th scope="col">N.º</th><th scope="col"><?= t('Fecha') ?></th><th scope="col"><?= t('Artículos') ?></th><th scope="col" class="tabla__numero"><?= t('Total') ?></th><th scope="col"><?= t('Estado') ?></th></tr></thead>
            <tbody>
<?php foreach ($presupuestos as $p): ?>
              <tr data-estado="<?= e($p['estado']) ?>"><td><strong><?= e(numero($p['id'])) ?></strong></td><td><?= e(fecha($p['creado_en'])) ?></td><td><strong><a href="presupuesto.php?id=<?= (int) $p['id'] ?>"><?= e(resumen_articulos($p['lineas'])) ?></a></strong><small><?= e(t(count($p['lineas']) === 1 ? '1 artículo' : '{n} artículos', ['n' => count($p['lineas'])])) ?></small></td><td class="tabla__numero"><?= $p['importe'] === null ? t('Pendiente') : e(euros($p['importe'])) ?></td><td><?= etiqueta_cliente($p['estado']) ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        </section>

        <section class="caja" aria-labelledby="titulo-pedidos">
          <div class="caja__cabecera">
            <h2 id="titulo-pedidos"><?= t('Mis pedidos y alquileres') ?></h2>
            <a class="enlace-flecha" href="pedidos.php"><?= t('Ver todos') ?> <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-pedidos">
          <table class="tabla">
            <thead><tr><th scope="col">N.º</th><th scope="col"><?= t('Fecha') ?></th><th scope="col"><?= t('Artículos') ?></th><th scope="col"><?= t('Origen') ?></th><th scope="col" class="tabla__numero"><?= t('Importe') ?></th><th scope="col"><?= t('Estado') ?></th></tr></thead>
            <tbody>
<?php foreach ($pedidos as $p): ?>
              <tr data-situacion="<?= $p['estado'] === 'entregado' ? 'finalizado' : 'en_curso' ?>"><td><strong><?= e(numero($p['id'])) ?></strong></td><td><?= e(fecha($p['creado_en'])) ?></td><td><strong><a href="pedido.php?id=<?= (int) $p['id'] ?>"><?= e(resumen_articulos($p['lineas'])) ?></a></strong><small><?= e($p['lineas'][0]['detalle'] ?? '') ?></small></td><td><?= e(origen_pedido($p)) ?></td><td class="tabla__numero"><?= e(euros($p['importe'])) ?></td><td><?= etiqueta_cliente($p['estado']) ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        </section>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
