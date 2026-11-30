<?php
/* Página: servicio-elevacion.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
require __DIR__ . '/php/catalogo.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Textos y tarifas del servicio, de la base de datos (php/catalogo.php).
   Si el administrador lo ha ocultado, se vuelve al listado de servicios. */
$servicio = servicios(idioma())['elevacion_operador'] ?? null;
if (!$servicio) redirigir('servicios.php');
$t = $servicio['tarifas'];   // tarifas por clave_unidad: con_operador_dia, con_operador_hora, sin_operador_dia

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
            <li aria-current="page"><?= t('Elevación con operador') ?></li>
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
              <img src="img/grua-con-operador.jpg" alt="<?= t('Operador manejando una grúa') ?>" width="960" height="640">
              <span class="galeria__cuenta">1 / 4</span>
            </div>
            <div class="galeria__miniaturas">
              <button type="button" aria-current="true" aria-label="<?= t('Ver la foto 1') ?>"><img src="img/grua-con-operador.jpg" alt="<?= t('Operador manejando una grúa') ?>" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="<?= t('Ver la foto 2') ?>"><img src="img/articulada-16m.jpg" alt="<?= t('Plataforma articulada') ?>" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="<?= t('Ver la foto 3') ?>"><img src="img/grua.jpg" alt="<?= t('Grúa autopropulsada') ?>" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="<?= t('Ver la foto 4') ?>"><img src="img/trabajo-nave.jpg" alt="<?= t('Estructura de una nave en construcción') ?>" width="960" height="640" loading="lazy"></button>
            </div>
          </div>

          <!-- Se envía a cesta-anadir.php, que guarda el artículo en la cesta (php/cesta.php) -->
          <form class="caja-blanca compra" action="cesta-anadir.php" method="post" data-validar data-calculo data-servidor data-formulario="anadir">
            <?= campo_token() ?>
            <input type="hidden" name="tipo" value="servicio">
            <input type="hidden" name="servicio" value="elevacion_operador">
            <div class="precio">
              <strong><?= euros($t['con_operador_dia']['tarifa']) ?> <?= t('/ día') ?></strong>
              <span><?= t('IVA incl., o') ?> <?= euros($t['con_operador_hora']['tarifa']) ?> <?= t('/ hora') ?></span>
            </div>
            <fieldset class="opciones-tarjeta">
              <legend><?= t('¿Con operador o sin él?') ?></legend>
              <label class="opcion-tarjeta">
                <input type="radio" name="opcion" value="con_operador" data-precio="<?= $t['con_operador_dia']['tarifa'] ?>" data-unidad="dia" data-texto="<?= t('con operador') ?>" checked>
                <span><strong><?= t('Con operador') ?></strong><small><?= euros($t['con_operador_dia']['tarifa']) ?> <?= t('/ día') ?></small></span>
              </label>
              <label class="opcion-tarjeta">
                <input type="radio" name="opcion" value="sin_operador" data-precio="<?= $t['sin_operador_dia']['tarifa'] ?>" data-unidad="dia" data-texto="<?= t('sin operador') ?>">
                <span><strong><?= t('Sin operador') ?></strong><small><?= euros($t['sin_operador_dia']['tarifa']) ?> <?= t('/ día') ?></small></span>
              </label>
            </fieldset>
            <div class="formulario__fila" data-fechas>
              <div class="campo">
                <label class="campo__etiqueta" for="elevacion-desde"><?= t('Desde*') ?></label>
                <input class="campo__control" id="elevacion-desde" name="fecha_inicio" type="date" required
                       data-filtro="fecha" aria-describedby="elevacion-desde-error">
                <p class="campo__error" id="elevacion-desde-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="elevacion-hasta"><?= t('Hasta*') ?></label>
                <input class="campo__control" id="elevacion-hasta" name="fecha_fin" type="date" required
                       data-filtro="fecha" aria-describedby="elevacion-hasta-error" data-desde="elevacion-desde">
                <p class="campo__error" id="elevacion-hasta-error"></p>
              </div>
            </div>
            <p class="compra__total" aria-live="polite"><span data-total-texto></span> <strong data-total-importe></strong></p>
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
            <p class="nota"><span class="icono icono-escudo" aria-hidden="true"></span> <?= t('Taller propio en Almería: revisamos cada máquina antes de entregarla.') ?></p>
            <a class="enlace-flecha" href="servicios.php"><span class="icono icono-flecha-izq" aria-hidden="true"></span> <?= t('Volver a Servicios') ?></a>
          </section>
        </div>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
