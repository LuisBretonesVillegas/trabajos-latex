<?php
/* Página: maquina.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

require RAIZ . '/php/catalogo.php';

/* La máquina de la dirección. El contenido de la ficha lo pinta js/ficha.js,
   pero el título y la descripción para los buscadores los pone ya el
   servidor; y si la máquina no existe, la respuesta es un 404 de verdad. */
$maquina = maquina_por_direccion(is_string($_GET['maquina'] ?? null) ? $_GET['maquina'] : '', idioma());
if (!$maquina) http_response_code(404);

$pagina = [
  'titulo'      => $maquina ? $maquina['nombre'] . ' | Hermagas SL' : 'Máquina no encontrada | Hermagas SL',
  'descripcion' => $maquina
    ? mb_strimwidth($maquina['nombre'] . ' ' . $maquina['anio'] . ', ' . $maquina['marca'] . ' ' . $maquina['modelo'] . '. ' . $maquina['descripcion'], 0, 160, '…')
    : 'Ficha de la máquina: fotos, precio de venta y de alquiler con IVA incluido, características y descripción.',
  'marco'       => 'sitio',
  'pagina'      => 'maquinaria',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js', 'ficha.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main class="interior" id="contenido">
    <div class="contenedor">

      <nav aria-label="<?= t('Ruta de navegación') ?>">
        <ol class="migas migas--claras">
          <li><a href="index.php"><?= t('Inicio') ?></a></li>
          <li aria-hidden="true"><span class="icono icono-siguiente"></span></li>
          <li><a href="maquinaria.php"><?= t('Venta y alquiler de maquinaria') ?></a></li>
          <li aria-hidden="true"><span class="icono icono-siguiente"></span></li>
          <li aria-current="page" id="miga-maquina"><?= t('Ficha de la máquina') ?></li>
        </ol>
      </nav>

      <!-- Si la dirección no corresponde a ninguna máquina publicada -->
      <section class="caja-blanca provisional" id="maquina-no-encontrada" hidden>
        <h1><?= t('No encontramos esa máquina') ?></h1>
        <p><?= t('Puede que ya se haya vendido o que la dirección no esté bien escrita.') ?></p>
        <a class="boton boton--naranja" href="maquinaria.php"><?= t('Ver toda la maquinaria') ?></a>
      </section>

      <!-- Los huecos de esta ficha los rellena js/ficha.js con los datos de la máquina -->
      <div id="ficha-maquina">
        <div class="ficha">
          <div class="galeria" id="maquina-galeria" data-galeria>
            <div class="galeria__principal">
              <img src="img/tijera-12m.jpg" alt="" width="960" height="640">
              <span class="galeria__cuenta"></span>
            </div>
            <div class="galeria__miniaturas"></div>
          </div>

          <!-- Se envía a cesta-anadir.php, que guarda el artículo en la cesta (php/cesta.php) -->
          <form class="caja-blanca compra" action="cesta-anadir.php" method="post" data-validar data-calculo data-servidor data-formulario="anadir">
            <?= campo_token() ?>
            <input type="hidden" name="tipo" value="maquina">
            <input type="hidden" name="maquina_id" value="<?= $maquina ? (int) $maquina['id'] : '' ?>">
            <div class="compra__etiquetas" id="maquina-etiquetas"></div>
            <h1 id="maquina-nombre"><?= t('Ficha de la máquina') ?></h1>
            <p class="texto-suave" id="maquina-dato"></p>
            <div class="compra__precios" id="maquina-precios"></div>

            <fieldset class="opciones-tarjeta" id="maquina-opciones">
              <legend><?= t('¿Compra o alquiler?') ?></legend>
            </fieldset>

            <div class="formulario__fila" data-fechas>
              <div class="campo">
                <label class="campo__etiqueta" for="maquina-desde"><?= t('Desde*') ?></label>
                <input class="campo__control" id="maquina-desde" name="fecha_inicio" type="date"
                       data-filtro="fecha" aria-describedby="maquina-desde-error">
                <p class="campo__error" id="maquina-desde-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="maquina-hasta"><?= t('Hasta*') ?></label>
                <input class="campo__control" id="maquina-hasta" name="fecha_fin" type="date"
                       data-filtro="fecha" data-desde="maquina-desde" aria-describedby="maquina-hasta-error">
                <p class="campo__error" id="maquina-hasta-error"></p>
              </div>
            </div>

            <p class="compra__total" id="maquina-total" aria-live="polite">
              <span data-total-texto></span> <strong data-total-importe></strong>
            </p>
            <p class="aviso" role="alert" hidden></p>

            <button class="boton boton--naranja boton--ancho" id="maquina-anadir" type="submit"><?= t('Añadir a la cesta') ?></button>
            <a class="boton boton--verde-borde boton--ancho" id="maquina-whatsapp" href="https://wa.me/34600000000"><?= t('Preguntar por WhatsApp') ?></a>
            <p class="compra__pie"><span class="icono icono-camion" aria-hidden="true"></span> <?= t('Transporte a la obra incluido en el precio') ?></p>
          </form>
        </div>

        <div class="ficha">
          <section class="ficha__datos" aria-labelledby="titulo-caracteristicas">
            <h2 id="titulo-caracteristicas"><?= t('Características') ?></h2>
            <table class="caracteristicas"><tbody id="maquina-caracteristicas"></tbody></table>
          </section>
          <section class="ficha__texto" aria-labelledby="titulo-descripcion">
            <h2 id="titulo-descripcion"><?= t('Descripción') ?></h2>
            <p id="maquina-descripcion"></p>
            <p class="nota"><span class="icono icono-escudo" aria-hidden="true"></span> <?= t('Revisión completa en taller: hidráulica, frenos, baterías y seguridad.') ?></p>
            <a class="enlace-flecha enlace-flecha--oscuro" href="maquinaria.php"><span class="icono icono-flecha-izq" aria-hidden="true"></span> <?= t('Volver al listado') ?></a>
          </section>
        </div>
        <noscript><p><?= t('Para ver la ficha active JavaScript o llámenos al') ?> <a href="tel:+34950000000">950 00 00 00</a>.</p></noscript>
      </div>

    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
