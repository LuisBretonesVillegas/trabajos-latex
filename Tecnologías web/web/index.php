<?php
/* Página: index.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
require __DIR__ . '/php/catalogo.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Trabajos que el administrador ha marcado para Inicio */
$trabajos = trabajos_inicio(idioma());

$pagina = [
  'titulo'      => t('Hermagas SL | Venta y alquiler de maquinaria en Almería'),
  'descripcion' => t('Venta y alquiler de maquinaria en Almería: plataformas elevadoras, manipuladores telescópicos y grúas. Elevación con operador, transporte a toda España, reparación y montaje.'),
  'marco'       => 'sitio',
  'pagina'      => 'inicio',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js', 'inicio.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main id="contenido">

    <!-- Foto de cabecera -->
    <section class="portada" aria-labelledby="titulo-portada">
      <div class="contenedor">
        <h1 id="titulo-portada"><?= t('Venta y alquiler de maquinaria en Almería: todo en una sola empresa') ?></h1>
        <p class="portada__texto"><?= t('Venta y alquiler de maquinaria, elevación con operador, transporte a toda España, reparación y montaje en nuestro taller.') ?></p>
        <div class="portada__botones">
          <a class="boton boton--naranja" href="maquinaria.php"><?= t('Ver maquinaria') ?></a>
          <a class="boton boton--transparente" href="servicios.php"><?= t('Ver servicios') ?></a>
        </div>
        <ul class="portada__ventajas">
          <li><span class="icono icono-escudo" aria-hidden="true"></span> <?= t('Segunda mano revisada') ?></li>
          <li><span class="icono icono-camion" aria-hidden="true"></span> <?= t('Transporte a toda España') ?></li>
          <li><span class="icono icono-usuarios" aria-hidden="true"></span> <?= t('Con operador si lo necesita') ?></li>
        </ul>
      </div>
    </section>

    <!-- Máquinas destacadas: las tarjetas las pone js/inicio.js a partir de js/datos.js -->
    <section class="seccion" aria-labelledby="titulo-destacadas">
      <div class="contenedor">
        <div class="seccion__cabecera">
          <div>
            <p class="antetitulo"><?= t('Precios con IVA incluido') ?></p>
            <h2 id="titulo-destacadas"><?= t('Máquinas disponibles esta semana') ?></h2>
          </div>
          <a class="enlace-flecha enlace-flecha--oscuro" href="maquinaria.php"><?= t('Ver toda la maquinaria') ?> <span class="icono icono-flecha" aria-hidden="true"></span></a>
        </div>
        <div class="carrusel" id="destacadas" tabindex="0" role="group" aria-label="<?= t('Máquinas destacadas') ?>"></div>
        <div class="carrusel__controles">
          <button class="boton-icono" id="destacadas-anterior" type="button" aria-label="<?= t('Máquinas anteriores') ?>"><span class="icono icono-anterior" aria-hidden="true"></span></button>
          <button class="boton-icono" id="destacadas-siguiente" type="button" aria-label="<?= t('Máquinas siguientes') ?>"><span class="icono icono-siguiente" aria-hidden="true"></span></button>
        </div>
        <noscript><p><?= t('Para ver las máquinas destacadas active JavaScript o entre en') ?> <a href="maquinaria.php"><?= t('Venta y alquiler de maquinaria') ?></a>.</p></noscript>
      </div>
    </section>

    <!-- Lo que hacemos -->
    <section class="seccion seccion--suave" aria-labelledby="titulo-servicios">
      <div class="contenedor">
        <div class="seccion__cabecera">
          <div>
            <p class="antetitulo"><?= t('Lo que hacemos') ?></p>
            <h2 id="titulo-servicios"><?= t('Máquina, transporte, operador y taller') ?></h2>
          </div>
        </div>
        <div class="rejilla rejilla--4">
          <article class="tarjeta tarjeta--enlace">
            <div class="tarjeta__foto"><img src="img/manipulador-14m.jpg" alt="<?= t('Manipulador telescópico delante de un edificio') ?>" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <h3><?= t('Venta y alquiler de maquinaria') ?></h3>
              <p class="tarjeta__dato"><?= t('Plataformas, manipuladores, grúas y vehículos, nuevos o revisados.') ?></p>
              <a class="enlace-flecha" href="maquinaria.php"><?= t('Ver maquinaria') ?> <span class="icono icono-flecha" aria-hidden="true"></span></a>
            </div>
          </article>
          <article class="tarjeta tarjeta--enlace">
            <div class="tarjeta__foto"><img src="img/grua-con-operador.jpg" alt="<?= t('Operador manejando una grúa') ?>" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <h3><?= t('Elevación con operador') ?></h3>
              <p class="tarjeta__dato"><?= t('Plataforma o grúa con operador para su obra.') ?></p>
              <a class="enlace-flecha" href="servicio-elevacion.php"><?= t('Ver servicio') ?><span class="solo-lectores"> <?= t('de elevación con operador') ?></span> <span class="icono icono-flecha" aria-hidden="true"></span></a>
            </div>
          </article>
          <article class="tarjeta tarjeta--enlace">
            <div class="tarjeta__foto"><img src="img/transporte.jpg" alt="<?= t('Excavadora cargada en una góndola de transporte') ?>" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <h3><?= t('Transporte de maquinaria') ?></h3>
              <p class="tarjeta__dato"><?= t('Su máquina o la nuestra, a cualquier punto de España.') ?></p>
              <a class="enlace-flecha" href="servicio-transporte.php"><?= t('Ver servicio') ?><span class="solo-lectores"> <?= t('de transporte de maquinaria') ?></span> <span class="icono icono-flecha" aria-hidden="true"></span></a>
            </div>
          </article>
          <article class="tarjeta tarjeta--enlace">
            <div class="tarjeta__foto"><img src="img/taller.jpg" alt="<?= t('Mecánicos reparando una máquina en el taller') ?>" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <h3><?= t('Reparación y montaje') ?></h3>
              <p class="tarjeta__dato"><?= t('En nuestro taller de Almería.') ?></p>
              <a class="enlace-flecha" href="servicio-reparacion.php"><?= t('Ver servicio') ?><span class="solo-lectores"> <?= t('de reparación y montaje') ?></span> <span class="icono icono-flecha" aria-hidden="true"></span></a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Trabajos destacados -->
    <section class="seccion" aria-labelledby="titulo-trabajos">
      <div class="contenedor">
        <div class="seccion__cabecera">
          <div>
            <p class="antetitulo"><?= t('Trabajos realizados') ?></p>
            <h2 id="titulo-trabajos"><?= t('Obras recientes de nuestros clientes') ?></h2>
          </div>
        </div>
        <div class="rejilla rejilla--3">
<?php foreach ($trabajos as $trabajo): ?>
          <article class="tarjeta">
            <div class="tarjeta__foto"><img src="<?= e($trabajo['foto'] ?? 'img/taller.jpg') ?>" alt="<?= e($trabajo['titulo']) ?>" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <p class="antetitulo"><?= e($trabajo['servicio']) ?></p>
              <h3><?= e($trabajo['titulo']) ?></h3>
              <p class="tarjeta__dato"><?= e($trabajo['municipio']) ?>, <?= e($trabajo['anio']) ?></p>
            </div>
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
