<?php
/* Página: servicio-elevacion.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Elevación con operador en Almería | Hermagas SL',
  'descripcion' => 'Plataforma o grúa con operador titulado para su obra en Almería, por horas o por días. Transporte a la obra incluido.',
  'marco'       => 'sitio',
  'pagina'      => 'servicios',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'sitio.js', 'ficha.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main id="contenido">

    <section class="titular">
      <div class="contenedor">
        <nav aria-label="Ruta de navegación">
          <ol class="migas">
            <li><a href="index.php">Inicio</a></li>
            <li aria-hidden="true"><span class="icono icono-siguiente"></span></li>
            <li><a href="servicios.php">Servicios</a></li>
            <li aria-hidden="true"><span class="icono icono-siguiente"></span></li>
            <li aria-current="page">Elevación con operador</li>
          </ol>
        </nav>
        <h1>Elevación con operador en Almería</h1>
        <p>Plataforma o grúa con operador titulado para su obra, por horas o por días.</p>
      </div>
    </section>

    <div class="interior">
      <div class="contenedor">

        <div class="ficha">
          <div class="galeria" data-galeria>
            <div class="galeria__principal">
              <img src="img/grua-con-operador.jpg" alt="Operador manejando una grúa" width="960" height="640">
              <span class="galeria__cuenta">1 / 4</span>
            </div>
            <div class="galeria__miniaturas">
              <button type="button" aria-current="true" aria-label="Ver la foto 1"><img src="img/grua-con-operador.jpg" alt="Operador manejando una grúa" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="Ver la foto 2"><img src="img/articulada-16m.jpg" alt="Plataforma articulada" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="Ver la foto 3"><img src="img/grua.jpg" alt="Grúa autopropulsada" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="Ver la foto 4"><img src="img/trabajo-nave.jpg" alt="Estructura de una nave en construcción" width="960" height="640" loading="lazy"></button>
            </div>
          </div>

          <form class="caja-blanca compra" action="#" method="post" data-validar data-calculo data-destino="cesta.php">
            <div class="precio">
              <strong>387,20 € / día</strong>
              <span>IVA incl., o 54,45 € / hora</span>
            </div>
            <fieldset class="opciones-tarjeta">
              <legend>¿Con operador o sin él?</legend>
              <label class="opcion-tarjeta">
                <input type="radio" name="opcion" value="con_operador" data-precio="387.2" data-unidad="dia" data-texto="con operador" checked>
                <span><strong>Con operador</strong><small>387,20 € / día</small></span>
              </label>
              <label class="opcion-tarjeta">
                <input type="radio" name="opcion" value="sin_operador" data-precio="254.1" data-unidad="dia" data-texto="sin operador">
                <span><strong>Sin operador</strong><small>254,10 € / día</small></span>
              </label>
            </fieldset>
            <div class="formulario__fila" data-fechas>
              <div class="campo">
                <label class="campo__etiqueta" for="elevacion-desde">Desde*</label>
                <input class="campo__control" id="elevacion-desde" name="fecha_inicio" type="date" required
                       data-filtro="fecha" aria-describedby="elevacion-desde-error">
                <p class="campo__error" id="elevacion-desde-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="elevacion-hasta">Hasta*</label>
                <input class="campo__control" id="elevacion-hasta" name="fecha_fin" type="date" required
                       data-filtro="fecha" aria-describedby="elevacion-hasta-error" data-desde="elevacion-desde">
                <p class="campo__error" id="elevacion-hasta-error"></p>
              </div>
            </div>
            <p class="compra__total" aria-live="polite"><span data-total-texto></span> <strong data-total-importe></strong></p>
            <p class="aviso" role="alert" hidden></p>
            <button class="boton boton--naranja boton--ancho" type="submit">Añadir a la cesta</button>
            <a class="boton boton--verde-borde boton--ancho" href="https://wa.me/34600000000">Preguntar por WhatsApp</a>
            <p class="compra__pie"><span class="icono icono-camion" aria-hidden="true"></span> Se añade a la cesta y se paga junto al resto, o se pide presupuesto.</p>
          </form>
        </div>

        <div class="ficha">
          <section class="ficha__datos" aria-labelledby="titulo-incluye">
            <h2 id="titulo-incluye">Qué incluye</h2>
            <ul class="incluye">
            <li><span class="icono icono-check" aria-hidden="true"></span> Máquina revisada y operador titulado</li>
            <li><span class="icono icono-check" aria-hidden="true"></span> Transporte a la obra incluido en Almería</li>
            <li><span class="icono icono-check" aria-hidden="true"></span> Seguro de responsabilidad civil</li>
            <li><span class="icono icono-check" aria-hidden="true"></span> Plataformas de 8 a 20 m y grúas de hasta 40 t</li>
            </ul>
          </section>
          <section class="ficha__texto" aria-labelledby="titulo-descripcion">
            <h2 id="titulo-descripcion">Descripción</h2>
            <p>Si no tiene operador o no quiere preocuparse de la máquina, nosotros nos encargamos. Llevamos la plataforma o la grúa a su obra con un operador con experiencia, que trabaja a sus órdenes durante las horas o los días que necesite. Es la forma más cómoda de hacer trabajos en altura puntuales: montaje de fachadas, cubiertas, rótulos o estructuras.</p>
            <p class="nota"><span class="icono icono-escudo" aria-hidden="true"></span> Taller propio en Almería: revisamos cada máquina antes de entregarla.</p>
            <a class="enlace-flecha" href="servicios.php"><span class="icono icono-flecha-izq" aria-hidden="true"></span> Volver a Servicios</a>
          </section>
        </div>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
