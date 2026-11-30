<?php
/* Página: legal.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => t('Aviso legal, privacidad y cookies | Hermagas SL'),
  'descripcion' => t('Aviso legal, política de privacidad, política de cookies y condiciones de compra de Hermagas SL.'),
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
        <nav aria-label="<?= t('Ruta de navegación') ?>">
          <ol class="migas">
            <li><a href="index.php"><?= t('Inicio') ?></a></li>
            <li aria-hidden="true"><span class="icono icono-siguiente"></span></li>
            <li aria-current="page"><?= t('Información legal') ?></li>
          </ol>
        </nav>
        <h1><?= t('Aviso legal, privacidad y cookies') ?></h1>
        <p><?= t('Quién está detrás de esta web y qué hacemos con sus datos.') ?></p>
      </div>
    </section>

    <div class="interior">
      <div class="contenedor legal">

        <nav class="caja-blanca legal__indice" aria-label="<?= t('En esta página') ?>">
          <a href="#aviso-legal"><?= t('Aviso legal') ?></a>
          <a href="#privacidad"><?= t('Política de privacidad') ?></a>
          <a href="#cookies"><?= t('Política de cookies') ?></a>
          <a href="#condiciones"><?= t('Condiciones de compra') ?></a>
          <a href="#aviso-cookies" data-abrir-cookies><?= t('Configurar cookies') ?></a>
        </nav>

        <!-- Texto provisional: los datos marcados como «pendiente» los tiene que dar la empresa,
             y el texto definitivo debe revisarlo quien lleve los asuntos legales de Hermagas. -->
        <div class="caja-blanca legal__texto">
          <p class="nota nota--ambar"><span class="icono icono-alerta" aria-hidden="true"></span> <?= t('Texto provisional. Los datos marcados como «pendiente» se completarán con los datos reales de la empresa.') ?></p>

          <section id="aviso-legal" aria-labelledby="t-aviso">
            <h2 id="t-aviso"><?= t('Aviso legal') ?></h2>
            <p><?= t('En cumplimiento de la Ley 34/2002, de servicios de la sociedad de la información y de comercio electrónico, se informa de los datos del titular de esta web:') ?></p>
            <ul>
              <li><?= t('Titular: Hermagas SL') ?></li>
              <li><?= t('CIF:') ?> <span class="pendiente"><?= t('pendiente') ?></span></li>
              <li><?= t('Domicilio: Pol. Ind. La Juaida, Almería (') ?><span class="pendiente"><?= t('pendiente') ?></span><?= t(': calle, número y código postal)') ?></li>
              <li><?= t('Teléfono: 950 00 00 00 (') ?><span class="pendiente"><?= t('pendiente') ?></span><?= t(': número real)') ?></li>
              <li><?= t('Correo electrónico: info@hermagas.es (') ?><span class="pendiente"><?= t('pendiente') ?></span><?= t(': correo real)') ?></li>
              <li><?= t('Datos registrales:') ?> <span class="pendiente"><?= t('pendiente') ?></span></li>
            </ul>
            <p><?= t('Los textos, las fotografías y el logotipo de esta web pertenecen a Hermagas SL o se usan con licencia. Los precios publicados incluyen el IVA.') ?></p>
          </section>

          <section id="privacidad" aria-labelledby="t-privacidad">
            <h2 id="t-privacidad"><?= t('Política de privacidad') ?></h2>
            <h3><?= t('Quién es el responsable de sus datos') ?></h3>
            <p><?= t('Hermagas SL, con los datos de contacto del aviso legal.') ?></p>
            <h3><?= t('Qué datos pedimos y para qué') ?></h3>
            <ul>
              <li><?= t('Al crear una cuenta: razón social o nombre, CIF o NIF, persona de contacto, teléfono y correo, para preparar sus presupuestos y que pueda seguirlos.') ?></li>
              <li><?= t('Al comprar: además, la dirección de entrega y la de facturación, para entregar el pedido y emitir la factura.') ?></li>
              <li><?= t('Al pedir presupuesto: el municipio de la obra y su mensaje, para responderle.') ?></li>
            </ul>
            <p><?= t('No pedimos ni guardamos los datos de su tarjeta: el pago se hace en la pasarela del banco.') ?></p>
            <h3><?= t('Cuánto tiempo los guardamos') ?></h3>
            <p><?= t('Mientras tenga cuenta y, después, el tiempo que obliga la ley para las facturas.') ?></p>
            <h3><?= t('Sus derechos') ?></h3>
            <p><?= t('Puede pedir el acceso a sus datos, su rectificación o su supresión, y oponerse a su uso, escribiendo a info@hermagas.es. También puede reclamar ante la Agencia Española de Protección de Datos.') ?></p>
          </section>

          <section id="cookies" aria-labelledby="t-cookies">
            <h2 id="t-cookies"><?= t('Política de cookies') ?></h2>
            <p><?= t('Una cookie es un dato pequeño que la web guarda en su navegador. Esta web usa dos tipos:') ?></p>
            <ul>
              <li><?= t('Necesarias: recuerdan su cesta, su sesión, el idioma elegido y su elección sobre las cookies. Sin ellas la web no funciona, y no necesitan su permiso.') ?></li>
              <li><?= t('De medición: nos dicen qué páginas se visitan más. Solo se usan si las acepta.') ?></li>
            </ul>
            <p><?= t('Puede cambiar su elección cuando quiera con «Configurar cookies», en el índice de esta página o en el pie de la web.') ?></p>
          </section>

          <section id="condiciones" aria-labelledby="t-condiciones">
            <h2 id="t-condiciones"><?= t('Condiciones de compra') ?></h2>
            <h3><?= t('Precios') ?></h3>
            <p><?= t('Todos los precios incluyen el IVA. Los artículos con «Precio: consultar» no se pueden comprar directamente: se pide presupuesto.') ?></p>
            <h3><?= t('Pago') ?></h3>
            <p><?= t('Con tarjeta, en la pasarela segura del banco. Los presupuestos aceptados se pagan desde «Mis presupuestos».') ?></p>
            <h3><?= t('Entrega') ?></h3>
            <p><?= t('Recogida en nuestro taller o entrega en la obra con nuestro camión. El transporte va incluido en el precio.') ?></p>
            <h3><?= t('Presupuestos') ?></h3>
            <p><?= t('Cada presupuesto indica hasta qué fecha es válido. Pasada esa fecha hay que pedir otro.') ?></p>
            <h3><?= t('Devoluciones y garantía') ?></h3>
            <p><span class="pendiente"><?= t('pendiente') ?></span><?= t(': condiciones de devolución y de garantía de la maquinaria nueva y de segunda mano.') ?></p>
          </section>
        </div>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
