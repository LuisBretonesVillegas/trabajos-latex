<?php
/* Página: cesta.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Quitar un artículo: cada botón «Quitar» es un formulario con la clave
   del artículo. Después se vuelve a esta misma página (y al recargar no
   se repite). */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (token_valido() && campo('formulario') === 'quitar') {
    cesta_quitar(campo('clave'));
    avisar('Artículo quitado de la cesta.');
  }
  redirigir('cesta.php');
}

require __DIR__ . '/php/catalogo.php';
$lineas = cesta_lineas(idioma());   // artículos con su precio calculado ahora
$total = cesta_total($lineas);
$consultar = cesta_hay_consultar($lineas);
$n = count($lineas);

$pagina = [
  'titulo'      => 'Su cesta | Hermagas SL',
  'descripcion' => 'Cesta de Hermagas: artículos, resumen y siguiente paso.',
  'marco'       => 'sitio',
  'pagina'      => 'cesta',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js', 'cesta.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main class="interior" id="contenido">
    <div class="contenedor">

        <!-- Barra de pasos de la compra -->
        <ol class="pasos" aria-label="Pasos de la compra">
          <li aria-current="step"><span>Cesta</span></li>
          <li><span>Entrega</span></li>
          <li><span>Datos</span></li>
          <li><span>Pago</span></li>
        </ol>

      <div class="cesta__titulo">
        <h1>Su cesta</h1>
        <p id="cesta-cuenta"><?= $n ?> <?= $n === 1 ? 'artículo' : 'artículos' ?></p>
      </div>

      <!-- Los artículos salen de la sesión (php/cesta.php) con el precio calculado
           ahora con la base de datos. data-importe vacío = «Precio: consultar»:
           js/cesta.js lo usa para decidir qué botones se ven. -->
      <div class="cesta" id="cesta-llena"<?= $n ? '' : ' hidden' ?>>
        <div>
          <div class="caja-blanca" id="articulos">
<?php foreach ($lineas as $l): ?>
            <article class="articulo" data-importe="<?= $l['importe'] === null ? '' : e($l['importe']) ?>">
              <img src="img/<?= e($l['foto']) ?>" alt="" width="960" height="640">
              <div>
                <span class="etiqueta <?= e($l['etiqueta'][1]) ?>"><?= e($l['etiqueta'][0]) ?></span>
                <h2><?= e($l['nombre']) ?></h2>
                <p class="articulo__dato"><?= e($l['dato']) ?></p>
                <div class="articulo__acciones">
                  <a href="<?= e($l['enlace']) ?>">Ver ficha<span class="solo-lectores"> de <?= e($l['nombre']) ?></span></a>
                  <form method="post">
                    <?= campo_token() ?>
                    <input type="hidden" name="formulario" value="quitar">
                    <input type="hidden" name="clave" value="<?= e($l['clave']) ?>">
                    <button type="submit">Quitar<span class="solo-lectores"> <?= e($l['nombre']) ?></span></button>
                  </form>
                </div>
              </div>
<?php if ($l['importe'] === null): ?>
              <p class="articulo__precio articulo__precio--consultar"><strong>Consultar</strong> <span><?= e($l['consultar']) ?></span></p>
<?php else: ?>
              <p class="articulo__precio"><strong><?= euros($l['importe']) ?></strong> <span><?= e($l['unitario']) ?></span></p>
<?php endif; ?>
            </article>
<?php endforeach; ?>
          </div>
          <p class="con-margen-arriba"><a class="enlace-flecha" href="maquinaria.php"><span class="icono icono-flecha-izq" aria-hidden="true"></span> Seguir mirando</a></p>
        </div>

        <aside class="cesta__lateral" aria-label="Resumen de la cesta">
          <section class="caja-blanca resumen" aria-labelledby="titulo-resumen">
            <h2 id="titulo-resumen">Resumen</h2>
            <dl class="resumen__lineas">
              <div><dt id="resumen-articulos">Artículos (<?= $n ?>)</dt><dd id="resumen-importe"><?= euros($total) ?></dd></div>
              <div><dt>Transporte a la obra</dt><dd class="resumen__incluido">Incluido</dd></div>
              <div id="resumen-consultar"<?= $consultar ? '' : ' hidden' ?>><dt class="texto-suave">Artículos con precio a medida</dt><dd class="resumen__consultar">A consultar</dd></div>
            </dl>
            <p class="resumen__total">Total <strong id="resumen-total" aria-live="polite"><?= euros($total) ?></strong></p>
            <p class="resumen__nota" id="resumen-nota">IVA incluido.</p>
          </section>

          <p class="nota nota--ambar" id="aviso-consultar"<?= $consultar ? '' : ' hidden' ?>><span class="icono icono-alerta" aria-hidden="true"></span> Hay artículos con precio a consultar: solo podrá solicitar presupuesto. Le responderemos por correo en 24 h laborables. Si los quita de la cesta, podrá comprar el resto ahora.</p>

          <div class="cesta__botones">
            <a class="boton boton--naranja" id="boton-comprar" href="cesta-entrega.php"<?= $consultar ? ' hidden' : '' ?>>Continuar con la compra</a>
            <a class="boton <?= $consultar ? 'boton--naranja' : 'boton--borde' ?>" id="boton-presupuesto" href="cesta-presupuesto.php">Solicitar presupuesto</a>
          </div>
          <ul class="cesta__garantias">
            <li><span class="icono icono-candado" aria-hidden="true"></span> Pago seguro con tarjeta en la pasarela del banco</li>
            <li><span class="icono icono-camion" aria-hidden="true"></span> Transporte a la obra incluido en el precio</li>
          </ul>
        </aside>
      </div>

      <section class="caja-blanca provisional" id="cesta-vacia"<?= $n ? ' hidden' : '' ?>>
        <h2>Su cesta está vacía</h2>
        <p>Añada una máquina o un servicio para comprarlo o para pedir presupuesto.</p>
        <a class="boton boton--naranja" href="maquinaria.php">Ver maquinaria</a>
        <a class="boton boton--borde" href="servicios.php">Ver servicios</a>
      </section>

    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
