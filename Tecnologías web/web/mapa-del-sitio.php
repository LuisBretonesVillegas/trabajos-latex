<?php
/* Página: mapa-del-sitio.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Mapa del sitio | Hermagas SL',
  'descripcion' => 'Todas las páginas de la web de Hermagas SL.',
  'marco'       => 'sitio',
  'pagina'      => 'mapa',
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
            <li aria-current="page">Mapa del sitio</li>
          </ol>
        </nav>
        <h1>Mapa del sitio</h1>
        <p>Todas las páginas de la web, de un vistazo.</p>
      </div>
    </section>

    <div class="interior">
      <div class="contenedor">
        <div class="caja-blanca mapa-sitio">
          <section aria-labelledby="m-maquinaria">
            <h2 id="m-maquinaria">Maquinaria</h2>
            <ul>
              <li><a href="index.php">Inicio</a></li>
              <li><a href="maquinaria.php">Venta y alquiler de maquinaria</a>
                <ul>
                  <li><a href="maquinaria.php?modalidad=venta">Maquinaria en venta</a></li>
                  <li><a href="maquinaria.php?modalidad=alquiler">Maquinaria en alquiler</a></li>
                  <li><a href="maquinaria.php?tipo=plataforma_elevadora">Plataformas elevadoras</a></li>
                  <li><a href="maquinaria.php?tipo=manipulador_telescopico">Manipuladores telescópicos</a></li>
                  <li><a href="maquinaria.php?tipo=grua">Grúas</a></li>
                  <li><a href="maquinaria.php?tipo=vehiculo_transporte">Vehículos de transporte</a></li>
                </ul>
              </li>
            </ul>
          </section>
          <section aria-labelledby="m-servicios">
            <h2 id="m-servicios">Servicios</h2>
            <ul>
              <li><a href="servicios.php">Servicios para maquinaria</a>
                <ul>
                  <li><a href="servicio-elevacion.php">Elevación con operador</a></li>
                  <li><a href="servicio-transporte.php">Transporte de maquinaria</a></li>
                  <li><a href="servicio-reparacion.php">Reparación y montaje</a></li>
                </ul>
              </li>
              <li><a href="contacto.php">Quiénes somos y contacto</a></li>
            </ul>
          </section>
          <section aria-labelledby="m-cuenta">
            <h2 id="m-cuenta">Su cuenta y su compra</h2>
            <ul>
              <li><a href="cesta.php">Cesta</a></li>
              <li><a href="acceso.php">Acceso de clientes</a></li>
              <li><a href="legal.php">Información legal</a>
                <ul>
                  <li><a href="legal.php#aviso-legal">Aviso legal</a></li>
                  <li><a href="legal.php#privacidad">Política de privacidad</a></li>
                  <li><a href="legal.php#cookies">Política de cookies</a></li>
                  <li><a href="legal.php#condiciones">Condiciones de compra</a></li>
                </ul>
              </li>
            </ul>
          </section>
        </div>
      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
