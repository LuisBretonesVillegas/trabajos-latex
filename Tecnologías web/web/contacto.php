<?php
/* Página: contacto.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Quiénes somos y contacto | Hermagas SL',
  'descripcion' => 'Hermagas SL: taller y alquiler de maquinaria en Almería, transporte y compraventa en toda España. Teléfono, WhatsApp, correo y cómo llegar al taller.',
  'marco'       => 'sitio',
  'pagina'      => 'contacto',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js'],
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
            <li aria-current="page">Quiénes somos y contacto</li>
          </ol>
        </nav>
        <h1>Quiénes somos y contacto</h1>
        <p>Taller y alquiler en Almería. Transporte y compraventa en toda España.</p>
      </div>
    </section>

    <div class="interior">
      <div class="contenedor">

        <section class="presentacion" aria-labelledby="titulo-quienes">
          <div class="presentacion__texto">
            <p class="antetitulo">Quiénes somos</p>
            <h2 id="titulo-quienes">Todo lo que necesita su obra, en un mismo sitio</h2>
            <p>Somos una empresa pequeña de Almería que reúne en un mismo sitio la venta y el alquiler de maquinaria, la elevación con operador, el transporte y la reparación. Usted trata con una sola empresa, de principio a fin.</p>
            <p>La maquinaria de segunda mano pasa por nuestro taller antes de venderla o alquilarla: la revisamos, la reparamos y se la entregamos lista para trabajar. Si quiere verla antes de decidir, venga al taller: le atendemos en persona.</p>
            <ul class="valores">
              <li><span class="icono icono-escudo" aria-hidden="true"></span> Seriedad</li>
              <li><span class="icono icono-estrella" aria-hidden="true"></span> Experiencia</li>
              <li><span class="icono icono-usuarios" aria-hidden="true"></span> Cercanía</li>
            </ul>
          </div>
          <figure class="presentacion__foto">
            <img src="img/taller.jpg" alt="Mecánicos de Hermagas reparando una máquina" width="960" height="640">
            <figcaption><span class="icono icono-llave" aria-hidden="true"></span> Nuestro taller en el Pol. Ind. La Juaida</figcaption>
          </figure>
        </section>

        <section aria-labelledby="titulo-donde">
          <h2 class="con-margen" id="titulo-donde">Dónde trabajamos</h2>
          <div class="dos-columnas">
            <article class="tarjeta tarjeta--horizontal">
              <div class="tarjeta__foto"><img src="img/hero-obra.jpg" alt="Plataformas elevadoras trabajando" width="1600" height="900" loading="lazy"></div>
              <div class="tarjeta__cuerpo">
                <span class="icono-marco"><span class="icono icono-llave" aria-hidden="true"></span></span>
                <p class="antetitulo">Taller y alquiler</p>
                <h3 class="titulo-tarjeta">Almería y provincias cercanas</h3>
                <p class="tarjeta__dato">Alquiler de maquinaria, elevación con operador y reparación en nuestro taller.</p>
              </div>
            </article>
            <article class="tarjeta tarjeta--horizontal">
              <div class="tarjeta__foto"><img src="img/transporte.jpg" alt="Excavadora cargada en una góndola" width="960" height="640" loading="lazy"></div>
              <div class="tarjeta__cuerpo">
                <span class="icono-marco"><span class="icono icono-camion" aria-hidden="true"></span></span>
                <p class="antetitulo">Transporte y compraventa</p>
                <h3 class="titulo-tarjeta">Toda España</h3>
                <p class="tarjeta__dato">Llevamos maquinaria a cualquier punto del país y vendemos a toda España.</p>
              </div>
            </article>
          </div>
        </section>

        <section aria-labelledby="titulo-contacto">
          <h2 id="titulo-contacto">Contacto</h2>
          <p class="texto-suave con-margen">Elija cómo prefiere hablar con nosotros. Respondemos el mismo día laborable.</p>
          <div class="rejilla rejilla--3">
            <div class="caja-blanca contacto-via">
              <span class="icono-marco icono-marco--azul"><span class="icono icono-telefono" aria-hidden="true"></span></span>
              <p class="texto-suave">Teléfono</p>
              <strong>950 00 00 00</strong>
              <a class="boton boton--ancho" href="tel:+34950000000">Llamar</a>
            </div>
            <div class="caja-blanca contacto-via">
              <span class="icono-marco icono-marco--verde"><span class="icono icono-mensaje" aria-hidden="true"></span></span>
              <p class="texto-suave">WhatsApp</p>
              <strong>600 00 00 00</strong>
              <a class="boton boton--verde-borde boton--ancho" href="https://wa.me/34600000000">Escribir</a>
            </div>
            <div class="caja-blanca contacto-via">
              <span class="icono-marco"><span class="icono icono-correo" aria-hidden="true"></span></span>
              <p class="texto-suave">Correo</p>
              <strong>info@hermagas.es</strong>
              <a class="boton boton--borde boton--ancho" href="mailto:info@hermagas.es">Enviar un correo</a>
            </div>
          </div>
        </section>

        <section class="dos-columnas dos-columnas--mapa" aria-labelledby="titulo-taller" id="taller">
          <!-- Mapa esquemático hecho con capas de CSS. Se cambiará por el mapa real cuando se tenga la dirección exacta. -->
          <div class="mapa">
            <a class="mapa__enlace" href="https://www.google.com/maps/search/?api=1&query=Pol%C3%ADgono+Industrial+La+Juaida+Almer%C3%ADa" target="_blank" rel="noopener">Ver mapa más grande <span class="icono icono-externo" aria-hidden="true"></span></a>
            <div class="mapa__marcador">
              <span class="icono icono-ubicacion" aria-hidden="true"></span>
              <p><strong>Hermagas SL</strong> Pol. Ind. La Juaida, Almería</p>
            </div>
          </div>
          <div class="caja-blanca datos-taller">
            <h2 class="titulo-caja" id="titulo-taller">Visítenos en el taller</h2>
            <ul class="datos-taller">
              <li>
                <span class="icono-marco"><span class="icono icono-ubicacion" aria-hidden="true"></span></span>
                <p><strong>Dirección</strong> <span>Pol. Ind. La Juaida<br>Almería</span></p>
              </li>
              <li>
                <span class="icono-marco"><span class="icono icono-reloj" aria-hidden="true"></span></span>
                <p><strong>Horario</strong> <span>Lunes a viernes: 8:00 a 14:00 y 16:00 a 18:00<br>Sábados y festivos: cerrado</span></p>
              </li>
            </ul>
            <a class="boton boton--naranja boton--ancho" href="https://www.google.com/maps/dir/?api=1&destination=Pol%C3%ADgono+Industrial+La+Juaida+Almer%C3%ADa" target="_blank" rel="noopener">Cómo llegar al taller</a>
            <p class="resumen__nota">Se abre Google Maps con la ruta desde donde esté.</p>
          </div>
        </section>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
