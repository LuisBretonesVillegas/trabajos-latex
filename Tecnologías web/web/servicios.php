<?php
/* Página: servicios.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Servicios para maquinaria en Almería | Hermagas SL',
  'descripcion' => 'Elevación con operador, transporte de maquinaria a toda España y reparación y montaje en nuestro taller de Almería. Todo en una sola empresa.',
  'marco'       => 'sitio',
  'pagina'      => 'servicios',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'sitio.js'],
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
            <li aria-current="page">Servicios para maquinaria</li>
          </ol>
        </nav>
        <h1>Servicios para maquinaria</h1>
        <p>Todo en una sola empresa: alquilamos la máquina, la llevamos a la obra, ponemos el operador y la reparamos en nuestro taller.</p>
      </div>
    </section>

    <div class="interior">
      <div class="contenedor">

        <div class="rejilla rejilla--3">
          <article class="tarjeta">
            <div class="tarjeta__foto">
              <img src="img/grua-con-operador.jpg" alt="Operador manejando una grúa" width="960" height="640">
            </div>
            <div class="tarjeta__cuerpo">
              <h2 class="servicio__titulo"><span class="icono-marco"><span class="icono icono-usuarios" aria-hidden="true"></span></span> Elevación con operador</h2>
              <p class="texto-suave">Plataforma o grúa con operador titulado para su obra, por horas o por días. Usted no se preocupa de nada.</p>
              <p class="tarjeta__precio">Desde 54,45 € <small>/ hora IVA incl.</small></p>
              <div class="servicio__botones">
                <a class="boton boton--naranja" href="servicio-elevacion.php">Ver y contratar<span class="solo-lectores"> elevación con operador</span></a>
              </div>
            </div>
          </article>

          <article class="tarjeta">
            <div class="tarjeta__foto"><img src="img/transporte.jpg" alt="Excavadora cargada en una góndola de transporte" width="960" height="640"></div>
            <div class="tarjeta__cuerpo">
              <h2 class="servicio__titulo"><span class="icono-marco"><span class="icono icono-camion" aria-hidden="true"></span></span> Transporte de maquinaria</h2>
              <p class="texto-suave">Su máquina o la nuestra, desde Almería a cualquier punto de España, en camión góndola.</p>
              <p class="tarjeta__precio">1,45 € <small>/ km IVA incl.</small></p>
              <div class="servicio__botones">
                <a class="boton boton--naranja" href="servicio-transporte.php">Ver y contratar<span class="solo-lectores"> transporte de maquinaria</span></a>
              </div>
            </div>
          </article>

          <article class="tarjeta">
            <div class="tarjeta__foto"><img src="img/taller.jpg" alt="Mecánicos reparando una máquina en el taller" width="960" height="640"></div>
            <div class="tarjeta__cuerpo">
              <h2 class="servicio__titulo"><span class="icono-marco"><span class="icono icono-llave" aria-hidden="true"></span></span> Reparación y montaje</h2>
              <p class="texto-suave">Reparamos y montamos maquinaria en nuestro taller de Almería: hidráulica, motor, frenos y seguridad.</p>
              <p class="tarjeta__precio tarjeta__precio--consultar">Precio: consultar <small>según la avería</small></p>
              <div class="servicio__botones">
                <a class="boton boton--naranja" href="servicio-reparacion.php">Ver y contratar<span class="solo-lectores"> reparación y montaje</span></a>
              </div>
            </div>
          </article>
        </div>

        <section class="bloque-marino" aria-labelledby="titulo-proveedor">
          <p class="antetitulo">Por qué Hermagas</p>
          <h2 id="titulo-proveedor">Del alquiler a la reparación sin cambiar de empresa</h2>
          <ol class="pasos-servicio">
            <li>
              <span class="pasos-servicio__numero"><span class="icono-marco"><span class="icono icono-caja" aria-hidden="true"></span></span> 01</span>
              <strong>Vendemos o alquilamos</strong> Maquinaria nueva o de segunda mano revisada.
            </li>
            <li>
              <span class="pasos-servicio__numero"><span class="icono-marco"><span class="icono icono-camion" aria-hidden="true"></span></span> 02</span>
              <strong>La llevamos a la obra</strong> Con nuestro camión, a toda España.
            </li>
            <li>
              <span class="pasos-servicio__numero"><span class="icono-marco"><span class="icono icono-usuarios" aria-hidden="true"></span></span> 03</span>
              <strong>Ponemos el operador</strong> Personal titulado y con experiencia.
            </li>
            <li>
              <span class="pasos-servicio__numero"><span class="icono-marco"><span class="icono icono-llave" aria-hidden="true"></span></span> 04</span>
              <strong>La reparamos</strong> En nuestro taller de Almería.
            </li>
          </ol>
          <div class="bloque-marino__pie">
            <p>¿No sabe qué necesita? Cuéntenos su obra y le aconsejamos.</p>
            <div>
              <a class="boton boton--blanco" href="tel:+34950000000">Llamar: 950 00 00 00</a>
              <a class="boton boton--verde" href="https://wa.me/34600000000">Escribir por WhatsApp</a>
            </div>
          </div>
        </section>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
