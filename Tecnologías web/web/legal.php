<?php
/* Página: legal.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Aviso legal, privacidad y cookies | Hermagas SL',
  'descripcion' => 'Aviso legal, política de privacidad, política de cookies y condiciones de compra de Hermagas SL.',
  'marco'       => 'sitio',
  'pagina'      => 'legal',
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
            <li aria-current="page">Información legal</li>
          </ol>
        </nav>
        <h1>Aviso legal, privacidad y cookies</h1>
        <p>Quién está detrás de esta web y qué hacemos con sus datos.</p>
      </div>
    </section>

    <div class="interior">
      <div class="contenedor legal">

        <nav class="caja-blanca legal__indice" aria-label="En esta página">
          <a href="#aviso-legal">Aviso legal</a>
          <a href="#privacidad">Política de privacidad</a>
          <a href="#cookies">Política de cookies</a>
          <a href="#condiciones">Condiciones de compra</a>
          <a href="#aviso-cookies" data-abrir-cookies>Configurar cookies</a>
        </nav>

        <!-- Texto provisional: los datos marcados como «pendiente» los tiene que dar la empresa,
             y el texto definitivo debe revisarlo quien lleve los asuntos legales de Hermagas. -->
        <div class="caja-blanca legal__texto">
          <p class="nota nota--ambar"><span class="icono icono-alerta" aria-hidden="true"></span> Texto provisional. Los datos marcados como «pendiente» se completarán con los datos reales de la empresa.</p>

          <section id="aviso-legal" aria-labelledby="t-aviso">
            <h2 id="t-aviso">Aviso legal</h2>
            <p>En cumplimiento de la Ley 34/2002, de servicios de la sociedad de la información y de comercio electrónico, se informa de los datos del titular de esta web:</p>
            <ul>
              <li>Titular: Hermagas SL</li>
              <li>CIF: <span class="pendiente">pendiente</span></li>
              <li>Domicilio: Pol. Ind. La Juaida, Almería (<span class="pendiente">pendiente</span>: calle, número y código postal)</li>
              <li>Teléfono: 950 00 00 00 (<span class="pendiente">pendiente</span>: número real)</li>
              <li>Correo electrónico: info@hermagas.es (<span class="pendiente">pendiente</span>: correo real)</li>
              <li>Datos registrales: <span class="pendiente">pendiente</span></li>
            </ul>
            <p>Los textos, las fotografías y el logotipo de esta web pertenecen a Hermagas SL o se usan con licencia. Los precios publicados incluyen el IVA.</p>
          </section>

          <section id="privacidad" aria-labelledby="t-privacidad">
            <h2 id="t-privacidad">Política de privacidad</h2>
            <h3>Quién es el responsable de sus datos</h3>
            <p>Hermagas SL, con los datos de contacto del aviso legal.</p>
            <h3>Qué datos pedimos y para qué</h3>
            <ul>
              <li>Al crear una cuenta: razón social o nombre, CIF o NIF, persona de contacto, teléfono y correo, para preparar sus presupuestos y que pueda seguirlos.</li>
              <li>Al comprar: además, la dirección de entrega y la de facturación, para entregar el pedido y emitir la factura.</li>
              <li>Al pedir presupuesto: el municipio de la obra y su mensaje, para responderle.</li>
            </ul>
            <p>No pedimos ni guardamos los datos de su tarjeta: el pago se hace en la pasarela del banco.</p>
            <h3>Cuánto tiempo los guardamos</h3>
            <p>Mientras tenga cuenta y, después, el tiempo que obliga la ley para las facturas.</p>
            <h3>Sus derechos</h3>
            <p>Puede pedir el acceso a sus datos, su rectificación o su supresión, y oponerse a su uso, escribiendo a info@hermagas.es. También puede reclamar ante la Agencia Española de Protección de Datos.</p>
          </section>

          <section id="cookies" aria-labelledby="t-cookies">
            <h2 id="t-cookies">Política de cookies</h2>
            <p>Una cookie es un dato pequeño que la web guarda en su navegador. Esta web usa dos tipos:</p>
            <ul>
              <li>Necesarias: recuerdan su cesta, su sesión y su elección sobre las cookies. Sin ellas la web no funciona, y no necesitan su permiso.</li>
              <li>De medición: nos dicen qué páginas se visitan más. Solo se usan si las acepta.</li>
            </ul>
            <p>Puede cambiar su elección cuando quiera con «Configurar cookies», en el índice de esta página o en el pie de la web.</p>
          </section>

          <section id="condiciones" aria-labelledby="t-condiciones">
            <h2 id="t-condiciones">Condiciones de compra</h2>
            <h3>Precios</h3>
            <p>Todos los precios incluyen el IVA. Los artículos con «Precio: consultar» no se pueden comprar directamente: se pide presupuesto.</p>
            <h3>Pago</h3>
            <p>Con tarjeta, en la pasarela segura del banco. Los presupuestos aceptados se pagan desde «Mis presupuestos».</p>
            <h3>Entrega</h3>
            <p>Recogida en nuestro taller o entrega en la obra con nuestro camión. El transporte va incluido en el precio.</p>
            <h3>Presupuestos</h3>
            <p>Cada presupuesto indica hasta qué fecha es válido. Pasada esa fecha hay que pedir otro.</p>
            <h3>Devoluciones y garantía</h3>
            <p><span class="pendiente">pendiente</span>: condiciones de devolución y de garantía de la maquinaria nueva y de segunda mano.</p>
          </section>
        </div>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
