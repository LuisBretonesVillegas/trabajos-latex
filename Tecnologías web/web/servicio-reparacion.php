<?php
/* Página: servicio-reparacion.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Reparación y montaje de maquinaria en Almería | Hermagas SL',
  'descripcion' => 'Reparación y montaje de maquinaria de obra en nuestro taller de Almería: hidráulica, motor, frenos y seguridad. Presupuesto sin compromiso.',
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
            <li aria-current="page">Reparación y montaje</li>
          </ol>
        </nav>
        <h1>Reparación y montaje de maquinaria en Almería</h1>
        <p>Reparamos y montamos maquinaria en nuestro taller del Pol. Ind. La Juaida.</p>
      </div>
    </section>

    <div class="interior">
      <div class="contenedor">

        <div class="ficha">
          <div class="galeria" data-galeria>
            <div class="galeria__principal">
              <img src="img/taller.jpg" alt="Mecánicos reparando una máquina en el taller" width="960" height="640">
              <span class="galeria__cuenta">1 / 4</span>
            </div>
            <div class="galeria__miniaturas">
              <button type="button" aria-current="true" aria-label="Ver la foto 1"><img src="img/taller.jpg" alt="Mecánicos reparando una máquina en el taller" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="Ver la foto 2"><img src="img/tijera-12m.jpg" alt="Plataformas de tijera" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="Ver la foto 3"><img src="img/manipulador-14m.jpg" alt="Manipulador telescópico" width="960" height="640" loading="lazy"></button>
              <button type="button" aria-current="false" aria-label="Ver la foto 4"><img src="img/transporte.jpg" alt="Excavadora sobre una góndola" width="960" height="640" loading="lazy"></button>
            </div>
          </div>

          <form class="caja-blanca compra" action="#" method="post" data-validar data-destino="cesta.php">
            <div class="precio precio--alquiler">
              <strong>Precio: consultar</strong>
              <span>Según la avería. Le enviamos el presupuesto antes de empezar.</span>
            </div>
            <div class="campo">
              <label class="campo__etiqueta" for="reparacion-detalle">Describa la avería o el montaje*</label>
              <textarea class="campo__control" id="reparacion-detalle" name="detalle" maxlength="300" required
                        data-filtro="mensaje" data-falta="Cuéntenos qué le pasa a la máquina (al menos 10 caracteres)."
                        aria-describedby="reparacion-detalle-ayuda reparacion-detalle-error"
                        placeholder="Ej.: la plataforma no sube y pierde aceite por el cilindro."></textarea>
              <p class="campo__ayuda" id="reparacion-detalle-ayuda">Marca, modelo y qué le ocurre. Máximo 300 caracteres.</p>
              <p class="campo__error" id="reparacion-detalle-error"></p>
            </div>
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
            <li><span class="icono icono-check" aria-hidden="true"></span> Diagnóstico de la avería en el taller</li>
            <li><span class="icono icono-check" aria-hidden="true"></span> Hidráulica, motor, frenos y seguridad</li>
            <li><span class="icono icono-check" aria-hidden="true"></span> Presupuesto antes de empezar</li>
            <li><span class="icono icono-check" aria-hidden="true"></span> Recogida y entrega con nuestro camión, si lo necesita</li>
            </ul>
          </section>
          <section class="ficha__texto" aria-labelledby="titulo-descripcion">
            <h2 id="titulo-descripcion">Descripción</h2>
            <p>Reparamos maquinaria de obra y elevación de cualquier marca, y montamos equipos y accesorios. Como el precio depende de la avería, este servicio no se compra directamente: se añade a la cesta y le enviamos un presupuesto sin compromiso. Si prefiere traer la máquina o verla con nosotros, le atendemos en el taller.</p>
            <p class="nota"><span class="icono icono-escudo" aria-hidden="true"></span> Taller en el Pol. Ind. La Juaida, Almería. Lunes a viernes, de 8:00 a 14:00 y de 16:00 a 18:00.</p>
            <a class="enlace-flecha" href="servicios.php"><span class="icono icono-flecha-izq" aria-hidden="true"></span> Volver a Servicios</a>
          </section>
        </div>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
