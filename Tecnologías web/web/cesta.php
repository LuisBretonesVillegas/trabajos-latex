<?php
/* Página: cesta.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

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
        <p id="cesta-cuenta">3 artículos</p>
      </div>

      <!-- Artículos de ejemplo: la cesta real llegará con el servidor (ver js/cesta.js).
           data-importe vacío = artículo con «Precio: consultar». -->
      <div class="cesta" id="cesta-llena">
        <div>
          <div class="caja-blanca" id="articulos">
            <article class="articulo" data-importe="574.75">
              <img src="img/tijera-12m.jpg" alt="" width="960" height="640">
              <div>
                <span class="etiqueta etiqueta--naranja">Alquiler</span>
                <h2>Plataforma de tijera 12 m</h2>
                <p class="articulo__dato">Alquiler, del 10/11/2026 al 14/11/2026 (5 días)</p>
                <p class="articulo__acciones">
                  <a href="maquina.php?maquina=plataforma-de-tijera-12-m">Cambiar fechas</a>
                  <button type="button" data-quitar>Quitar<span class="solo-lectores"> Plataforma de tijera 12 m</span></button>
                </p>
              </div>
              <p class="articulo__precio"><strong>574,75 €</strong> <span>114,95 € / día IVA incl.</span></p>
            </article>
            <article class="articulo" data-importe="774.40">
              <img src="img/grua-con-operador.jpg" alt="" width="960" height="640">
              <div>
                <span class="etiqueta etiqueta--azul">Servicio</span>
                <h2>Elevación con operador</h2>
                <p class="articulo__dato">Con operador, del 17/11/2026 al 18/11/2026 (2 días)</p>
                <p class="articulo__acciones">
                  <a href="servicio-elevacion.php">Cambiar fechas</a>
                  <button type="button" data-quitar>Quitar<span class="solo-lectores"> Elevación con operador</span></button>
                </p>
              </div>
              <p class="articulo__precio"><strong>774,40 €</strong> <span>387,20 € / día IVA incl.</span></p>
            </article>
            <article class="articulo" data-importe="">
              <img src="img/grua.jpg" alt="" width="960" height="640">
              <div>
                <span class="etiqueta etiqueta--marino">Compra</span>
                <h2>Grúa autopropulsada 40 t</h2>
                <p class="articulo__dato">Compra, Segunda mano revisada, 2015</p>
                <p class="articulo__acciones">
                  <button type="button" data-quitar>Quitar<span class="solo-lectores"> Grúa autopropulsada 40 t</span></button>
                </p>
              </div>
              <p class="articulo__precio articulo__precio--consultar"><strong>Consultar</strong> <span>Precio a medida</span></p>
            </article>
          </div>
          <p class="con-margen-arriba"><a class="enlace-flecha" href="maquinaria.php"><span class="icono icono-flecha-izq" aria-hidden="true"></span> Seguir mirando</a></p>
        </div>

        <aside class="cesta__lateral" aria-label="Resumen de la cesta">
          <section class="caja-blanca resumen" aria-labelledby="titulo-resumen">
            <h2 id="titulo-resumen">Resumen</h2>
            <dl class="resumen__lineas">
              <div><dt id="resumen-articulos">Artículos (3)</dt><dd id="resumen-importe">1.349,15 €</dd></div>
              <div><dt>Transporte a la obra</dt><dd class="resumen__incluido">Incluido</dd></div>
              <div id="resumen-consultar"><dt class="texto-suave">Artículos con precio a medida</dt><dd class="resumen__consultar">A consultar</dd></div>
            </dl>
            <p class="resumen__total">Total <strong id="resumen-total" aria-live="polite">1.349,15 €</strong></p>
            <p class="resumen__nota" id="resumen-nota">IVA incluido. Más 1 artículo con precio a consultar.</p>
          </section>

          <p class="nota nota--ambar" id="aviso-consultar"><span class="icono icono-alerta" aria-hidden="true"></span> Hay un artículo con precio a consultar: al final solo podrá solicitar presupuesto. Le responderemos por correo en 24 h laborables. Si lo quita de la cesta, podrá comprar el resto ahora.</p>

          <div class="cesta__botones">
            <a class="boton boton--naranja" id="boton-comprar" href="cesta-entrega.php" hidden>Continuar con la compra</a>
            <a class="boton boton--naranja" id="boton-presupuesto" href="cesta-presupuesto.php">Solicitar presupuesto</a>
          </div>
          <ul class="cesta__garantias">
            <li><span class="icono icono-candado" aria-hidden="true"></span> Pago seguro con tarjeta en la pasarela del banco</li>
            <li><span class="icono icono-camion" aria-hidden="true"></span> Transporte a la obra incluido en el precio</li>
          </ul>
        </aside>
      </div>

      <section class="caja-blanca provisional" id="cesta-vacia" hidden>
        <h2>Su cesta está vacía</h2>
        <p>Añada una máquina o un servicio para comprarlo o para pedir presupuesto.</p>
        <a class="boton boton--naranja" href="maquinaria.php">Ver maquinaria</a>
        <a class="boton boton--borde" href="servicios.php">Ver servicios</a>
      </section>

    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
