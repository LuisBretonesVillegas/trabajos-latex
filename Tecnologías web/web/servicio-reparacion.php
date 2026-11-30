<?php
/* Página: servicio-reparacion.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
require __DIR__ . '/php/catalogo.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Textos y tarifas del servicio, de la base de datos (php/catalogo.php).
   Si el administrador lo ha ocultado, se vuelve al listado de servicios. */
$servicio = servicios(idioma())['reparacion_montaje'] ?? null;
if (!$servicio) redirigir('servicios.php');

$pagina = [
  'titulo'      => $servicio['titulo_seo'] . ' | Hermagas SL',
  'descripcion' => $servicio['resumen'],
  'marco'       => 'sitio',
  'pagina'      => 'servicios',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js', 'ficha.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main id="contenido">

    <section class="titular">
      <div class="contenedor">
        <nav aria-label="<?= t('Ruta de navegación') ?>">
          <ol class="migas">
            <li><a href="index.php"><?= t('Inicio') ?></a></li>
            <li aria-hidden="true"><span class="icono icono-siguiente"></span></li>
            <li><a href="servicios.php"><?= t('Servicios') ?></a></li>
            <li aria-hidden="true"><span class="icono icono-siguiente"></span></li>
            <li aria-current="page"><?= t('Reparación y montaje') ?></li>
          </ol>
        </nav>
        <h1><?= e($servicio['titulo_seo']) ?></h1>
        <p><?= e($servicio['resumen']) ?></p>
      </div>
    </section>

    <div class="interior">
      <div class="contenedor">

        <div class="ficha">
          <div class="galeria" data-galeria>
            <div class="galeria__principal">
              <img src="img/taller.jpg" alt="<?= t('Mecánicos reparando una máquina en el taller') ?>" width="960" height="640">
              <span class="galeria__cuenta">1 / 4</span>
            </div>
            <div class="galeria__miniaturas">
              <button type="button" aria-current="true" aria-label="<?= t('Ver la foto 1') ?>"><img src="img/taller.jpg" alt="<?= t('Mecánicos reparando una máquina en el taller') ?>" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="<?= t('Ver la foto 2') ?>"><img src="img/tijera-12m.jpg" alt="<?= t('Plataformas de tijera') ?>" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="<?= t('Ver la foto 3') ?>"><img src="img/manipulador-14m.jpg" alt="<?= t('Manipulador telescópico') ?>" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="<?= t('Ver la foto 4') ?>"><img src="img/transporte.jpg" alt="<?= t('Excavadora sobre una góndola') ?>" width="960" height="640" loading="lazy"></button>
            </div>
          </div>

          <!-- Se envía a cesta-anadir.php, que guarda el artículo en la cesta (php/cesta.php) -->
          <form class="caja-blanca compra" action="cesta-anadir.php" method="post" data-validar data-servidor data-formulario="anadir">
            <?= campo_token() ?>
            <input type="hidden" name="tipo" value="servicio">
            <input type="hidden" name="servicio" value="reparacion_montaje">
            <div class="precio precio--alquiler">
              <strong><?= t('Precio: consultar') ?></strong>
              <span><?= t('Según la avería. Le enviamos el presupuesto antes de empezar.') ?></span>
            </div>
            <div class="campo">
              <label class="campo__etiqueta" for="reparacion-detalle"><?= t('Describa la avería o el montaje*') ?></label>
              <textarea class="campo__control" id="reparacion-detalle" name="detalle" maxlength="300" required
                        data-filtro="mensaje" data-falta="Cuéntenos qué le pasa a la máquina (al menos 10 caracteres)."
                        aria-describedby="reparacion-detalle-ayuda reparacion-detalle-error"
                        placeholder="<?= t('Ej.: la plataforma no sube y pierde aceite por el cilindro.') ?>"></textarea>
              <p class="campo__ayuda" id="reparacion-detalle-ayuda"><?= t('Marca, modelo y qué le ocurre. Máximo 300 caracteres.') ?></p>
              <p class="campo__error" id="reparacion-detalle-error"></p>
            </div>
            <p class="aviso" role="alert" hidden></p>
            <button class="boton boton--naranja boton--ancho" type="submit"><?= t('Añadir a la cesta') ?></button>
            <a class="boton boton--verde-borde boton--ancho" href="https://wa.me/34600000000"><?= t('Preguntar por WhatsApp') ?></a>
            <p class="compra__pie"><span class="icono icono-camion" aria-hidden="true"></span> <?= t('Se añade a la cesta y se paga junto al resto, o se pide presupuesto.') ?></p>
          </form>
        </div>

        <div class="ficha">
          <section class="ficha__datos" aria-labelledby="titulo-incluye">
            <h2 id="titulo-incluye"><?= t('Qué incluye') ?></h2>
            <ul class="incluye">
<?php foreach ($servicio['puntos'] as $punto): ?>
              <li><span class="icono icono-check" aria-hidden="true"></span> <?= e($punto) ?></li>
<?php endforeach; ?>
            </ul>
          </section>
          <section class="ficha__texto" aria-labelledby="titulo-descripcion">
            <h2 id="titulo-descripcion"><?= t('Descripción') ?></h2>
            <p><?= e($servicio['descripcion']) ?></p>
            <p class="nota"><span class="icono icono-escudo" aria-hidden="true"></span> <?= t('Taller en el Pol. Ind. La Juaida, Almería. Lunes a viernes, de 8:00 a 14:00 y de 16:00 a 18:00.') ?></p>
            <a class="enlace-flecha" href="servicios.php"><span class="icono icono-flecha-izq" aria-hidden="true"></span> <?= t('Volver a Servicios') ?></a>
          </section>
        </div>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
