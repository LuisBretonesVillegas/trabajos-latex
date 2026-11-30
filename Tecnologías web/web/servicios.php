<?php
/* Página: servicios.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
require __DIR__ . '/php/catalogo.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Texto corto y tarifa principal de cada servicio, de la base de datos */
$servicios = servicios(idioma());

$pagina = [
  'titulo'      => t('Servicios para maquinaria en Almería | Hermagas SL'),
  'descripcion' => t('Elevación con operador, transporte de maquinaria a toda España y reparación y montaje en nuestro taller de Almería. Todo en una sola empresa.'),
  'marco'       => 'sitio',
  'pagina'      => 'servicios',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js'],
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
            <li aria-current="page"><?= t('Servicios para maquinaria') ?></li>
          </ol>
        </nav>
        <h1><?= t('Servicios para maquinaria') ?></h1>
        <p><?= t('Todo en una sola empresa: alquilamos la máquina, la llevamos a la obra, ponemos el operador y la reparamos en nuestro taller.') ?></p>
      </div>
    </section>

    <div class="interior">
      <div class="contenedor">

        <div class="rejilla rejilla--3">
          <article class="tarjeta">
            <div class="tarjeta__foto">
              <img src="img/grua-con-operador.jpg" alt="<?= t('Operador manejando una grúa') ?>" width="960" height="640">
            </div>
            <div class="tarjeta__cuerpo">
              <h2 class="servicio__titulo"><span class="icono-marco"><span class="icono icono-usuarios" aria-hidden="true"></span></span> <?= t('Elevación con operador') ?></h2>
              <p class="texto-suave"><?= e($servicios['elevacion_operador']['resumen']) ?></p>
              <?= precio_servicio($servicios['elevacion_operador']) ?>
              <div class="servicio__botones">
                <a class="boton boton--naranja" href="servicio-elevacion.php"><?= t('Ver y contratar') ?><span class="solo-lectores"> <?= t('elevación con operador') ?></span></a>
              </div>
            </div>
          </article>

          <article class="tarjeta">
            <div class="tarjeta__foto"><img src="img/transporte.jpg" alt="<?= t('Excavadora cargada en una góndola de transporte') ?>" width="960" height="640"></div>
            <div class="tarjeta__cuerpo">
              <h2 class="servicio__titulo"><span class="icono-marco"><span class="icono icono-camion" aria-hidden="true"></span></span> <?= t('Transporte de maquinaria') ?></h2>
              <p class="texto-suave"><?= e($servicios['transporte']['resumen']) ?></p>
              <?= precio_servicio($servicios['transporte']) ?>
              <div class="servicio__botones">
                <a class="boton boton--naranja" href="servicio-transporte.php"><?= t('Ver y contratar') ?><span class="solo-lectores"> <?= t('transporte de maquinaria') ?></span></a>
              </div>
            </div>
          </article>

          <article class="tarjeta">
            <div class="tarjeta__foto"><img src="img/taller.jpg" alt="<?= t('Mecánicos reparando una máquina en el taller') ?>" width="960" height="640"></div>
            <div class="tarjeta__cuerpo">
              <h2 class="servicio__titulo"><span class="icono-marco"><span class="icono icono-llave" aria-hidden="true"></span></span> <?= t('Reparación y montaje') ?></h2>
              <p class="texto-suave"><?= e($servicios['reparacion_montaje']['resumen']) ?></p>
              <?= precio_servicio($servicios['reparacion_montaje']) ?>
              <div class="servicio__botones">
                <a class="boton boton--naranja" href="servicio-reparacion.php"><?= t('Ver y contratar') ?><span class="solo-lectores"> <?= t('reparación y montaje') ?></span></a>
              </div>
            </div>
          </article>
        </div>

        <section class="bloque-marino" aria-labelledby="titulo-proveedor">
          <p class="antetitulo"><?= t('Por qué Hermagas') ?></p>
          <h2 id="titulo-proveedor"><?= t('Del alquiler a la reparación sin cambiar de empresa') ?></h2>
          <ol class="pasos-servicio">
            <li>
              <span class="pasos-servicio__numero"><span class="icono-marco"><span class="icono icono-caja" aria-hidden="true"></span></span> 01</span>
              <strong><?= t('Vendemos o alquilamos') ?></strong> <?= t('Maquinaria nueva o de segunda mano revisada.') ?>
            </li>
            <li>
              <span class="pasos-servicio__numero"><span class="icono-marco"><span class="icono icono-camion" aria-hidden="true"></span></span> 02</span>
              <strong><?= t('La llevamos a la obra') ?></strong> <?= t('Con nuestro camión, a toda España.') ?>
            </li>
            <li>
              <span class="pasos-servicio__numero"><span class="icono-marco"><span class="icono icono-usuarios" aria-hidden="true"></span></span> 03</span>
              <strong><?= t('Ponemos el operador') ?></strong> <?= t('Personal titulado y con experiencia.') ?>
            </li>
            <li>
              <span class="pasos-servicio__numero"><span class="icono-marco"><span class="icono icono-llave" aria-hidden="true"></span></span> 04</span>
              <strong><?= t('La reparamos') ?></strong> <?= t('En nuestro taller de Almería.') ?>
            </li>
          </ol>
          <div class="bloque-marino__pie">
            <p><?= t('¿No sabe qué necesita? Cuéntenos su obra y le aconsejamos.') ?></p>
            <div>
              <a class="boton boton--blanco" href="tel:+34950000000"><?= t('Llamar: 950 00 00 00') ?></a>
              <a class="boton boton--verde" href="https://wa.me/34600000000"><?= t('Escribir por WhatsApp') ?></a>
            </div>
          </div>
        </section>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
