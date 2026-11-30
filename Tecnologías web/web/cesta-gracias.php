<?php
/* Página: cesta-gracias.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => t('Gracias por su compra | Hermagas SL'),
  'descripcion' => t('Confirmación de la compra en Hermagas.'),
  'marco'       => 'sitio',
  'pagina'      => 'cesta',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main class="interior" id="contenido">
    <div class="contenedor">
      <section class="caja-blanca confirmacion">
        <span class="confirmacion__icono"><span class="icono icono-check" aria-hidden="true"></span></span>
        <h1><?= t('Gracias por su compra') ?></h1>
        <p><?= t('Hemos recibido el pago y ya estamos preparando su pedido. Le hemos enviado la confirmación y la factura por correo.') ?></p>
        <p class="confirmacion__numero"><?= t('Número de pedido') ?> <strong>0008</strong></p>
        <ul class="confirmacion__siguiente">
          <li><span class="icono icono-check" aria-hidden="true"></span> <span><?= t('Le llamaremos para acordar la entrega en la obra o la recogida en el taller.') ?></span></li>
          <li><span class="icono icono-check" aria-hidden="true"></span> <span><?= t('Recibirá un correo cada vez que su pedido cambie de estado: pagado, en preparación y entregado.') ?></span></li>
          <li><span class="icono icono-check" aria-hidden="true"></span> <span><?= t('Si tiene cuenta de cliente, puede seguir el pedido desde «Mis pedidos y alquileres».') ?></span></li>
        </ul>
        <div class="confirmacion__botones">
          <a class="boton boton--naranja" href="index.php"><?= t('Volver a Inicio') ?></a>
          <a class="boton boton--borde" href="maquinaria.php"><?= t('Ver más maquinaria') ?></a>
        </div>
      </section>
    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
