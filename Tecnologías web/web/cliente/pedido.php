<?php
/* Página: cliente/pedido.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/cliente.php';

/* Solo pedidos del cliente que ha entrado (php/cliente.php) */
$yo = requerir_rol('cliente', '../acceso.php');
$p = pedido_cliente($yo['id'], ctype_digit(parametro('id')) ? (int) parametro('id') : 0);
if (!$p) {
  avisar('Ese pedido no existe.', 'error');
  redirigir('pedidos.php');
}
$numero = numero($p['id']);
/* Pasos del seguimiento: los que ya han pasado salen en verde */
$pasos = ['pagado' => 1, 'en_preparacion' => 2, 'entregado' => 3][$p['estado']];

$pagina = [
  'titulo'      => t('Pedido n.º {n} | Hermagas SL', ['n' => $numero]),
  'descripcion' => '',
  'marco'       => 'panel-cliente',
  'pagina'      => 'pedidos',
  'seccion'     => 'pedidos',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="pedidos.php"><?= t('Mis pedidos y alquileres') ?></a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span><?= e(t('Pedido n.º {n}', ['n' => $numero])) ?></span></p>
        <div class="panel__cabecera"><h1><?= e(t('Pedido n.º {n}', ['n' => $numero])) ?></h1> <?= etiqueta_cliente($p['estado']) ?></div>
        <p class="panel__entrada"><?= e(t('Pagado el {fecha}', ['fecha' => fecha($p['fecha_pago'])]) . ', ' . origen_pedido($p)) ?></p>
        <div class="panel__columnas">
          <div class="panel__apilado">
            <section class="caja" aria-labelledby="t-articulos">
              <h2 id="t-articulos"><?= t('Artículos') ?></h2>
              <ul class="lineas">
<?php foreach ($p['lineas'] as $l): ?>
                <li><img src="../<?= e($l['foto']) ?>" alt="" width="960" height="640"><p><strong><?= e($l['nombre']) ?></strong><span><?= e($l['detalle']) ?></span></p><b><?= $l['importe'] === null ? '' : e(euros($l['importe'])) ?></b></li>
<?php endforeach; ?>
              </ul>
              <dl class="datos-lista"><div><dt><span class="icono icono-camion" aria-hidden="true"></span> <?= t('Transporte a la obra') ?></dt><dd class="resumen__incluido"><?= t('Incluido') ?></dd></div></dl>
              <p class="total-caja"><span><b><?= t('Total pagado') ?></b><small><?= e(t('IVA incluido ({sin} sin IVA).', ['sin' => euros(round($p['importe'] / 1.21, 2))])) ?></small></span> <strong><?= e(euros($p['importe'])) ?></strong></p>
            </section>
            <section class="caja" aria-labelledby="t-seguimiento">
              <h2 id="t-seguimiento"><?= t('Seguimiento') ?></h2>
              <ol class="historial">
                <li><span class="icono-marco icono-marco--verde"><span class="icono icono-check" aria-hidden="true"></span></span><p><strong><?= t('Pagado') ?></strong><span><?= e(t('{fecha}, pago con tarjeta recibido', ['fecha' => fecha($p['fecha_pago'])])) ?></span></p></li>
                <li><span class="icono-marco<?= $pasos >= 2 ? ' icono-marco--verde' : '' ?>"><span class="icono icono-llave" aria-hidden="true"></span></span><p><strong><?= t('En preparación') ?></strong><span><?= t($pasos >= 2 ? 'Revisamos la máquina en el taller' : 'Pendiente') ?></span></p></li>
                <li><span class="icono-marco<?= $pasos >= 3 ? ' icono-marco--verde' : ' icono-marco--azul' ?>"><span class="icono icono-camion" aria-hidden="true"></span></span><p><strong><?= t('Entregado') ?></strong><span><?= t($pasos >= 3 ? 'Entregado' : 'Pendiente: le llamaremos para acordar la hora') ?></span></p></li>
              </ol>
            </section>
          </div>
          <div class="panel__apilado">
            <section class="caja" aria-labelledby="t-entrega">
              <h2 id="t-entrega"><?= t('Entrega y factura') ?></h2>
              <dl class="datos-lista">
                <div><dt><?= t('Entrega') ?></dt><dd><?= t($p['entrega'] === 'recogida_en_taller' ? 'Recogida en el taller' : 'En la obra') ?></dd></div>
<?php if ($p['entrega'] === 'transporte_incluido'): ?>
                <div><dt><?= t('Dirección') ?></dt><dd><?= e($p['entrega_direccion']) ?><br><?= e(trim($p['entrega_cp'] . ' ' . $p['entrega_municipio'])) ?></dd></div>
<?php endif; ?>
                <div><dt><?= t('Facturado a') ?></dt><dd><?= e($p['empresa'] ?: $p['nombre_contacto']) ?><br><?= e($p['nif_cif']) ?></dd></div>
                <div><dt><?= t('Origen') ?></dt><dd><?= e(origen_pedido($p)) ?></dd></div>
              </dl>
            </section>
            <p class="nota nota--azul"><span class="icono icono-telefono" aria-hidden="true"></span> <?= t('¿Necesita cambiar algo del pedido? Llámenos al 950 00 00 00 o escríbanos por WhatsApp.') ?></p>
          </div>
        </div>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
