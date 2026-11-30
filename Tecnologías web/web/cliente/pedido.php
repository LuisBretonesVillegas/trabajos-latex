<?php
/* Página: cliente/pedido.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => t('Pedido n.º 0008 | Hermagas SL'),
  'descripcion' => '',
  'marco'       => 'panel-cliente',
  'pagina'      => 'pedidos',
  'seccion'     => 'pedidos',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="pedidos.php"><?= t('Mis pedidos y alquileres') ?></a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span><?= t('Pedido n.º 0008') ?></span></p>
        <div class="panel__cabecera"><h1><?= t('Pedido n.º 0008') ?></h1> <span class="etiqueta etiqueta--ambar"><?= t('En preparación') ?></span></div>
        <p class="panel__entrada"><?= t('Pagado el 05/11/2026, Compra online') ?></p>
        <div class="panel__columnas">
          <div class="panel__apilado">
            <section class="caja" aria-labelledby="t-articulos">
              <h2 id="t-articulos"><?= t('Artículos') ?></h2>
              <ul class="lineas">
                <li><img src="../img/tijera-12m.jpg" alt="" width="960" height="640"><p><strong><?= t('Plataforma de tijera 12 m') ?></strong><span><?= t('Alquiler, del 10/11 al 14/11/2026 (5 días), En curso') ?></span></p><b>574,75 €</b></li>
                <li><img src="../img/grua-con-operador.jpg" alt="" width="960" height="640"><p><strong><?= t('Elevación con operador') ?></strong><span><?= t('Con operador, del 17/11 al 18/11/2026 (2 días), Reservado') ?></span></p><b>774,40 €</b></li>
              </ul>
              <dl class="datos-lista"><div><dt><span class="icono icono-camion" aria-hidden="true"></span> <?= t('Transporte a la obra') ?></dt><dd class="resumen__incluido"><?= t('Incluido') ?></dd></div></dl>
              <p class="total-caja"><span><b><?= t('Total pagado') ?></b><small><?= t('IVA incluido (1.115 € sin IVA)') ?></small></span> <strong>1.349,15 €</strong></p>
            </section>
            <section class="caja" aria-labelledby="t-seguimiento">
              <h2 id="t-seguimiento"><?= t('Seguimiento') ?></h2>
              <ol class="historial">
                <li><span class="icono-marco icono-marco--verde"><span class="icono icono-check" aria-hidden="true"></span></span><p><strong><?= t('Pagado') ?></strong><span><?= t('05/11/2026, pago con tarjeta recibido') ?></span></p></li>
                <li><span class="icono-marco"><span class="icono icono-llave" aria-hidden="true"></span></span><p><strong><?= t('En preparación') ?></strong><span><?= t('06/11/2026, revisamos la máquina en el taller') ?></span></p></li>
                <li><span class="icono-marco icono-marco--azul"><span class="icono icono-camion" aria-hidden="true"></span></span><p><strong><?= t('Entregado') ?></strong><span><?= t('Pendiente: le llamaremos para acordar la hora') ?></span></p></li>
              </ol>
            </section>
          </div>
          <div class="panel__apilado">
            <section class="caja" aria-labelledby="t-entrega">
              <h2 id="t-entrega"><?= t('Entrega y factura') ?></h2>
              <dl class="datos-lista">
                <div><dt><?= t('Entrega') ?></dt><dd><?= t('En la obra') ?></dd></div>
                <div><dt><?= t('Dirección') ?></dt><dd><?= t('Calle Rambla de Belén, 14') ?><br><?= t('04007 Almería') ?></dd></div>
                <div><dt><?= t('Facturado a') ?></dt><dd><?= t('Construcciones Almanzora SL') ?></dd></div>
                <div><dt><?= t('Origen') ?></dt><dd><?= t('Compra online') ?></dd></div>
              </dl>
            </section>
            <p class="nota nota--azul"><span class="icono icono-telefono" aria-hidden="true"></span> <?= t('¿Necesita cambiar algo del pedido? Llámenos al 950 00 00 00 o escríbanos por WhatsApp.') ?></p>
          </div>
        </div>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
