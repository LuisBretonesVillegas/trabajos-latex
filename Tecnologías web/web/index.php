<?php
/* Página: index.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Hermagas SL | Venta y alquiler de maquinaria en Almería',
  'descripcion' => 'Venta y alquiler de maquinaria en Almería: plataformas elevadoras, manipuladores telescópicos y grúas. Elevación con operador, transporte a toda España, reparación y montaje.',
  'marco'       => 'sitio',
  'pagina'      => 'inicio',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'sitio.js', 'inicio.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main id="contenido">

    <!-- Foto de cabecera -->
    <section class="portada" aria-labelledby="titulo-portada">
      <div class="contenedor">
        <h1 id="titulo-portada">Venta y alquiler de maquinaria en Almería: todo en una sola empresa</h1>
        <p class="portada__texto">Venta y alquiler de maquinaria, elevación con operador, transporte a toda España, reparación y montaje en nuestro taller.</p>
        <div class="portada__botones">
          <a class="boton boton--naranja" href="maquinaria.php">Ver maquinaria</a>
          <a class="boton boton--transparente" href="servicios.php">Ver servicios</a>
        </div>
        <ul class="portada__ventajas">
          <li><span class="icono icono-escudo" aria-hidden="true"></span> Segunda mano revisada</li>
          <li><span class="icono icono-camion" aria-hidden="true"></span> Transporte a toda España</li>
          <li><span class="icono icono-usuarios" aria-hidden="true"></span> Con operador si lo necesita</li>
        </ul>
      </div>
    </section>

    <!-- Máquinas destacadas: las tarjetas las pone js/inicio.js a partir de js/datos.js -->
    <section class="seccion" aria-labelledby="titulo-destacadas">
      <div class="contenedor">
        <div class="seccion__cabecera">
          <div>
            <p class="antetitulo">Precios con IVA incluido</p>
            <h2 id="titulo-destacadas">Máquinas disponibles esta semana</h2>
          </div>
          <a class="enlace-flecha enlace-flecha--oscuro" href="maquinaria.php">Ver toda la maquinaria <span class="icono icono-flecha" aria-hidden="true"></span></a>
        </div>
        <div class="carrusel" id="destacadas" tabindex="0" role="group" aria-label="Máquinas destacadas"></div>
        <div class="carrusel__controles">
          <button class="boton-icono" id="destacadas-anterior" type="button" aria-label="Máquinas anteriores"><span class="icono icono-anterior" aria-hidden="true"></span></button>
          <button class="boton-icono" id="destacadas-siguiente" type="button" aria-label="Máquinas siguientes"><span class="icono icono-siguiente" aria-hidden="true"></span></button>
        </div>
        <noscript><p>Para ver las máquinas destacadas active JavaScript o entre en <a href="maquinaria.php">Venta y alquiler de maquinaria</a>.</p></noscript>
      </div>
    </section>

    <!-- Lo que hacemos -->
    <section class="seccion seccion--suave" aria-labelledby="titulo-servicios">
      <div class="contenedor">
        <div class="seccion__cabecera">
          <div>
            <p class="antetitulo">Lo que hacemos</p>
            <h2 id="titulo-servicios">Máquina, transporte, operador y taller</h2>
          </div>
        </div>
        <div class="rejilla rejilla--4">
          <article class="tarjeta tarjeta--enlace">
            <div class="tarjeta__foto"><img src="img/manipulador-14m.jpg" alt="Manipulador telescópico delante de un edificio" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <h3>Venta y alquiler de maquinaria</h3>
              <p class="tarjeta__dato">Plataformas, manipuladores, grúas y vehículos, nuevos o revisados.</p>
              <a class="enlace-flecha" href="maquinaria.php">Ver maquinaria <span class="icono icono-flecha" aria-hidden="true"></span></a>
            </div>
          </article>
          <article class="tarjeta tarjeta--enlace">
            <div class="tarjeta__foto"><img src="img/grua-con-operador.jpg" alt="Operador manejando una grúa" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <h3>Elevación con operador</h3>
              <p class="tarjeta__dato">Plataforma o grúa con operador para su obra.</p>
              <a class="enlace-flecha" href="servicio-elevacion.php">Ver servicio<span class="solo-lectores"> de elevación con operador</span> <span class="icono icono-flecha" aria-hidden="true"></span></a>
            </div>
          </article>
          <article class="tarjeta tarjeta--enlace">
            <div class="tarjeta__foto"><img src="img/transporte.jpg" alt="Excavadora cargada en una góndola de transporte" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <h3>Transporte de maquinaria</h3>
              <p class="tarjeta__dato">Su máquina o la nuestra, a cualquier punto de España.</p>
              <a class="enlace-flecha" href="servicio-transporte.php">Ver servicio<span class="solo-lectores"> de transporte de maquinaria</span> <span class="icono icono-flecha" aria-hidden="true"></span></a>
            </div>
          </article>
          <article class="tarjeta tarjeta--enlace">
            <div class="tarjeta__foto"><img src="img/taller.jpg" alt="Mecánicos reparando una máquina en el taller" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <h3>Reparación y montaje</h3>
              <p class="tarjeta__dato">En nuestro taller de Almería.</p>
              <a class="enlace-flecha" href="servicio-reparacion.php">Ver servicio<span class="solo-lectores"> de reparación y montaje</span> <span class="icono icono-flecha" aria-hidden="true"></span></a>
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
            <p class="antetitulo">Trabajos realizados</p>
            <h2 id="titulo-trabajos">Obras recientes de nuestros clientes</h2>
          </div>
        </div>
        <div class="rejilla rejilla--3">
          <article class="tarjeta">
            <div class="tarjeta__foto"><img src="img/grua-con-operador.jpg" alt="Grúa con operador trabajando en una fachada" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <p class="antetitulo">Elevación con operador</p>
              <h3>Montaje de fachada ventilada</h3>
              <p class="tarjeta__dato">Roquetas de Mar, 2025</p>
            </div>
          </article>
          <article class="tarjeta">
            <div class="tarjeta__foto"><img src="img/trabajo-nave.jpg" alt="Estructura metálica de una nave al atardecer" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <p class="antetitulo">Elevación con operador</p>
              <h3>Estructura de nave agrícola</h3>
              <p class="tarjeta__dato">El Ejido, 2025</p>
            </div>
          </article>
          <article class="tarjeta">
            <div class="tarjeta__foto"><img src="img/transporte.jpg" alt="Excavadora sobre una góndola lista para el traslado" width="960" height="640" loading="lazy"></div>
            <div class="tarjeta__cuerpo">
              <p class="antetitulo">Transporte de maquinaria</p>
              <h3>Traslado de excavadora a Murcia</h3>
              <p class="tarjeta__dato">Almería a Murcia, 2024</p>
            </div>
          </article>
        </div>
      </div>
    </section>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
