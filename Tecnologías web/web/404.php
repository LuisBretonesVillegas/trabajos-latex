<?php
/* Página: 404.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => t('Página no encontrada | Hermagas SL'),
  'descripcion' => t('La página que busca no existe en la web de Hermagas SL.'),
  'marco'       => 'sitio',
  'pagina'      => 'error',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main id="contenido">
    <section class="error-404">
      <div class="contenedor">
        <p class="error-404__numero" aria-hidden="true">404</p>
        <h1><?= t('No encontramos esta página') ?></h1>
        <p><?= t('Puede que la dirección esté mal escrita o que la página ya no exista. Desde aquí puede volver a lo más buscado.') ?></p>
        <div class="error-404__enlaces">
          <a class="boton boton--naranja" href="index.php"><?= t('Ir a Inicio') ?></a>
          <a class="boton boton--borde" href="maquinaria.php"><?= t('Ver maquinaria') ?></a>
          <a class="boton boton--borde" href="servicios.php"><?= t('Ver servicios') ?></a>
          <a class="boton boton--borde" href="contacto.php"><?= t('Contacto') ?></a>
        </div>
      </div>
    </section>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
