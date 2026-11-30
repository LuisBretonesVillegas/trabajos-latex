<?php
/* Página: cesta-solicitud.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

/* El número de la solicitud que se acaba de guardar (cesta-presupuesto.php).
   Si se llega aquí sin haber enviado nada, se vuelve a la cesta. */
$solicitud = $_SESSION['ultima_solicitud'] ?? null;
if (!$solicitud) redirigir('cesta.php');

$pagina = [
  'titulo'      => t('Solicitud enviada | Hermagas SL'),
  'descripcion' => t('Confirmación de la solicitud de presupuesto en Hermagas.'),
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
        <h1><?= t('Solicitud enviada') ?></h1>
        <p><?= t('Hemos recibido su solicitud de presupuesto. Le responderemos por correo en 24 horas laborables, sin compromiso.') ?></p>
        <p class="confirmacion__numero"><?= t('Número de solicitud') ?> <strong><?= numero($solicitud) ?></strong></p>
        <ul class="confirmacion__siguiente">
          <li><span class="icono icono-check" aria-hidden="true"></span> <span><?= t('Preparamos el presupuesto con los artículos de su cesta.') ?></span></li>
          <li><span class="icono icono-check" aria-hidden="true"></span> <span><?= t('Le avisamos por correo cuando esté listo.') ?></span></li>
          <li><span class="icono icono-check" aria-hidden="true"></span> <span><?= t('Desde') ?> <a href="cliente/presupuestos.php"><?= t('«Mis presupuestos»') ?></a> <?= t('podrá aceptarlo y pagarlo, pedir otro o rechazarlo.') ?></span></li>
        </ul>
        <div class="confirmacion__botones">
          <a class="boton boton--naranja" href="index.php"><?= t('Volver a Inicio') ?></a>
          <a class="boton boton--borde" href="maquinaria.php"><?= t('Ver más maquinaria') ?></a>
        </div>
      </section>
    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
