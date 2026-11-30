<?php
/* Página: proximamente.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => t('Página en construcción | Hermagas SL'),
  'descripcion' => t('Página de Hermagas SL todavía en construcción.'),
  'marco'       => 'sitio',
  'pagina'      => 'provisional',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main id="contenido">
    <section class="provisional">
      <div class="contenedor">
        <p class="antetitulo"><?= t('Página en construcción') ?></p>
        <h1><?= t('Esta página todavía no está programada') ?></h1>
        <p><?= t('Estamos pasando el diseño de Hermagas a HTML, CSS y JavaScript por partes. Ya puede ver Inicio, el catálogo de maquinaria, el acceso de clientes y el panel de administración.') ?></p>
        <a class="boton boton--naranja" href="index.php"><?= t('Volver a Inicio') ?></a>
        <a class="boton boton--borde" href="maquinaria.php"><?= t('Ver maquinaria') ?></a>
      </div>
    </section>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
