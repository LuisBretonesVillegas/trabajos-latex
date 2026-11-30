<?php
/* Página: cesta-entrega.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => t('Entrega | Hermagas SL'),
  'descripcion' => t('Cesta de Hermagas, paso 2: recogida en el taller o entrega en la obra.'),
  'marco'       => 'sitio',
  'pagina'      => 'cesta',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main class="interior" id="contenido">
    <div class="contenedor">

        <!-- Barra de pasos de la compra -->
        <ol class="pasos" aria-label="<?= t('Pasos de la compra') ?>">
          <li class="pasos__hecho"><span class="solo-lectores"><?= t('Hecho:') ?> </span><span><?= t('Cesta') ?></span></li>
          <li aria-current="step"><span><?= t('Entrega') ?></span></li>
          <li><span><?= t('Datos') ?></span></li>
          <li><span><?= t('Pago') ?></span></li>
        </ol>

      <form class="cesta" action="#" method="post" data-validar data-destino="cesta-datos.php">
        <div class="caja-blanca formulario">
          <h1 class="titulo-caja"><?= t('¿Cómo quiere recibir las máquinas?') ?></h1>
          <p class="aviso" role="alert" hidden></p>

          <fieldset class="opciones-tarjeta opciones-tarjeta--columna">
            <legend class="solo-lectores"><?= t('Forma de entrega') ?></legend>
            <label class="opcion-tarjeta">
              <input type="radio" name="entrega" value="recogida_en_taller">
              <span class="icono icono-tienda" aria-hidden="true"></span>
              <span><strong><?= t('Recogida en nuestro taller') ?></strong><small><?= t('Pol. Ind. La Juaida, Almería. L a V, 8:00 a 14:00 y 16:00 a 18:00') ?></small></span>
            </label>
            <label class="opcion-tarjeta">
              <input type="radio" name="entrega" value="transporte_incluido" checked>
              <span class="icono icono-camion" aria-hidden="true"></span>
              <span><strong><?= t('Entrega en la obra') ?></strong><small><?= t('La llevamos con nuestro camión: el transporte va incluido en el precio') ?></small></span>
            </label>
          </fieldset>

          <!-- La dirección solo se pide (y solo se valida) si se elige «Entrega en la obra» -->
          <div class="formulario" data-visible-si="entrega=transporte_incluido">
              <div class="campo">
                <label class="campo__etiqueta" for="entrega-direccion"><?= t('Dirección de la obra*') ?></label>
                <input class="campo__control" id="entrega-direccion" name="entrega_direccion" type="text" required
                       data-filtro="texto" aria-describedby="entrega-direccion-error" maxlength="200" autocomplete="street-address" data-falta="Escriba la dirección de la obra.">
                <p class="campo__error" id="entrega-direccion-error"></p>
              </div>
            <div class="formulario__fila formulario__fila--3">
              <div class="campo">
                <label class="campo__etiqueta" for="entrega-municipio"><?= t('Municipio*') ?></label>
                <input class="campo__control" id="entrega-municipio" name="entrega_municipio" type="text" required
                       data-filtro="texto" aria-describedby="entrega-municipio-error" maxlength="80" autocomplete="address-level2" data-falta="Escriba el municipio.">
                <p class="campo__error" id="entrega-municipio-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="entrega-cp"><?= t('Código postal*') ?></label>
                <input class="campo__control" id="entrega-cp" name="entrega_cp" type="text" required
                       data-filtro="cp" aria-describedby="entrega-cp-error" maxlength="5" inputmode="numeric" autocomplete="postal-code">
                <p class="campo__error" id="entrega-cp-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="entrega-provincia"><?= t('Provincia*') ?></label>
                <input class="campo__control" id="entrega-provincia" name="entrega_provincia" type="text" required
                       data-filtro="texto" aria-describedby="entrega-provincia-error" maxlength="60" autocomplete="address-level1" data-falta="Escriba la provincia.">
                <p class="campo__error" id="entrega-provincia-error"></p>
              </div>
            </div>
            <div class="campo">
              <label class="campo__etiqueta" for="entrega-indicaciones"><?= t('Indicaciones para la entrega') ?></label>
              <textarea class="campo__control" id="entrega-indicaciones" name="indicaciones" maxlength="300"
                        data-filtro="mensaje" aria-describedby="entrega-indicaciones-error"
                        placeholder="<?= t('Ej.: acceso por la calle trasera; llamar al encargado al llegar.') ?>"></textarea>
              <p class="campo__error" id="entrega-indicaciones-error"></p>
            </div>
          </div>

          <p class="nota nota--azul"><span class="icono icono-camion" aria-hidden="true"></span> <?= t('El transporte es opcional y va incluido en el precio: si elige la recogida en el taller, el importe no cambia. El transporte contratado como servicio ya lleva su origen y su destino, y aquí no se vuelve a pedir.') ?></p>
        </div>

        <aside class="cesta__lateral" aria-label="<?= t('Resumen de la compra') ?>">
            <section class="caja-blanca resumen" aria-labelledby="titulo-resumen">
              <h2 id="titulo-resumen"><?= t('Resumen') ?></h2>
              <dl class="resumen__lineas">
                <div><dt><?= t('Plataforma de tijera 12 m') ?></dt><dd>574,75 €</dd></div>
                <div><dt><?= t('Elevación con operador') ?></dt><dd>774,40 €</dd></div>
                <div><dt><?= t('Transporte a la obra') ?></dt><dd class="resumen__incluido"><?= t('Incluido') ?></dd></div>
              </dl>
              <p class="resumen__total"><?= t('Total') ?> <strong>1.349,15 €</strong></p>
              <p class="resumen__nota"><?= t('IVA incluido (1.115 € sin IVA).') ?></p>
            </section>
          <div class="cesta__botones cesta__botones--fila">
            <a class="boton boton--borde" href="cesta.php"><?= t('Atrás') ?></a>
            <button class="boton boton--naranja" type="submit"><?= t('Continuar') ?></button>
          </div>
        </aside>
      </form>

    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
