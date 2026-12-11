<?php
/* Página: contacto.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/).
   El formulario «Escríbanos» se guarda en la tabla mensajes_contacto; el
   Administrador lo ve en la portada del panel (admin/index.php). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  [$d, $errores] = validar([
    'nombre'     => 'nombre',
    'email'      => 'correo',
    'telefono'   => ['telefono', 'opcional' => true],
    'mensaje'    => ['mensaje', 'maximo' => 2000],
    'privacidad' => 'casilla',
  ]);
  if (!token_valido()) {
    rechazar('contacto', $d, [], 'La página ha caducado. Vuelva a intentarlo.');
  } elseif ($errores) {
    rechazar('contacto', $d, $errores);
  } else {
    /* A un robot (campo trampa relleno) se le dice que todo ha ido bien,
       pero no se guarda nada: así no sabe que lo hemos descubierto */
    if (!es_robot()) {
      ejecutar('INSERT INTO mensajes_contacto (nombre, email, telefono, mensaje) VALUES (?, ?, ?, ?)',
               [$d['nombre'], $d['email'], $d['telefono'] ?: null, $d['mensaje']]);
    }
    avisar('Mensaje enviado. Le responderemos el mismo día laborable.', 'correcto', 'contacto');
    redirigir('contacto.php#escribanos');
  }
}
/* Si el cliente ha entrado, el nombre y el correo salen ya escritos */
$yo = $_SESSION['usuario'] ?? null;

$pagina = [
  'titulo'      => t('Quiénes somos y contacto | Hermagas SL'),
  'descripcion' => t('Hermagas SL: taller y alquiler de maquinaria en Almería, transporte y compraventa en toda España. Teléfono, WhatsApp, correo y cómo llegar al taller.'),
  'marco'       => 'sitio',
  'pagina'      => 'contacto',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js', 'validacion.js'],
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
            <li aria-current="page"><?= t('Quiénes somos y contacto') ?></li>
          </ol>
        </nav>
        <h1><?= t('Quiénes somos y contacto') ?></h1>
        <p><?= t('Taller y alquiler en Almería. Transporte y compraventa en toda España.') ?></p>
      </div>
    </section>

    <div class="interior">
      <div class="contenedor">

        <section class="presentacion" aria-labelledby="titulo-quienes">
          <div class="presentacion__texto">
            <p class="antetitulo"><?= t('Quiénes somos') ?></p>
            <h2 id="titulo-quienes"><?= t('Todo lo que necesita su obra, en un mismo sitio') ?></h2>
            <p><?= t('Somos una empresa pequeña de Almería que reúne en un mismo sitio la venta y el alquiler de maquinaria, la elevación con operador, el transporte y la reparación. Usted trata con una sola empresa, de principio a fin.') ?></p>
            <p><?= t('La maquinaria de segunda mano pasa por nuestro taller antes de venderla o alquilarla: la revisamos, la reparamos y se la entregamos lista para trabajar. Si quiere verla antes de decidir, venga al taller: le atendemos en persona.') ?></p>
            <ul class="valores">
              <li><span class="icono icono-escudo" aria-hidden="true"></span> <?= t('Seriedad') ?></li>
              <li><span class="icono icono-estrella" aria-hidden="true"></span> <?= t('Experiencia') ?></li>
              <li><span class="icono icono-usuarios" aria-hidden="true"></span> <?= t('Cercanía') ?></li>
            </ul>
          </div>
          <figure class="presentacion__foto">
            <img src="img/taller.jpg" alt="<?= t('Mecánicos de Hermagas reparando una máquina') ?>" width="960" height="640">
            <figcaption><span class="icono icono-llave" aria-hidden="true"></span> <?= t('Nuestro taller en el Pol. Ind. La Juaida') ?></figcaption>
          </figure>
        </section>

        <section aria-labelledby="titulo-donde">
          <h2 class="con-margen" id="titulo-donde"><?= t('Dónde trabajamos') ?></h2>
          <div class="dos-columnas">
            <article class="tarjeta tarjeta--horizontal">
              <div class="tarjeta__foto"><img src="img/hero-obra.jpg" alt="<?= t('Plataformas elevadoras trabajando') ?>" width="1600" height="900" loading="lazy"></div>
              <div class="tarjeta__cuerpo">
                <span class="icono-marco"><span class="icono icono-llave" aria-hidden="true"></span></span>
                <p class="antetitulo"><?= t('Taller y alquiler') ?></p>
                <h3 class="titulo-tarjeta"><?= t('Almería y provincias cercanas') ?></h3>
                <p class="tarjeta__dato"><?= t('Alquiler de maquinaria, elevación con operador y reparación en nuestro taller.') ?></p>
              </div>
            </article>
            <article class="tarjeta tarjeta--horizontal">
              <div class="tarjeta__foto"><img src="img/transporte.jpg" alt="<?= t('Excavadora cargada en una góndola') ?>" width="960" height="640" loading="lazy"></div>
              <div class="tarjeta__cuerpo">
                <span class="icono-marco"><span class="icono icono-camion" aria-hidden="true"></span></span>
                <p class="antetitulo"><?= t('Transporte y compraventa') ?></p>
                <h3 class="titulo-tarjeta"><?= t('Toda España') ?></h3>
                <p class="tarjeta__dato"><?= t('Llevamos maquinaria a cualquier punto del país y vendemos a toda España.') ?></p>
              </div>
            </article>
          </div>
        </section>

        <section aria-labelledby="titulo-contacto">
          <h2 id="titulo-contacto"><?= t('Contacto') ?></h2>
          <p class="texto-suave con-margen"><?= t('Elija cómo prefiere hablar con nosotros. Respondemos el mismo día laborable.') ?></p>
          <div class="rejilla rejilla--3">
            <div class="caja-blanca contacto-via">
              <span class="icono-marco icono-marco--azul"><span class="icono icono-telefono" aria-hidden="true"></span></span>
              <p class="texto-suave"><?= t('Teléfono') ?></p>
              <strong>950 00 00 00</strong>
              <a class="boton boton--ancho" href="tel:+34950000000"><?= t('Llamar') ?></a>
            </div>
            <div class="caja-blanca contacto-via">
              <span class="icono-marco icono-marco--verde"><span class="icono icono-mensaje" aria-hidden="true"></span></span>
              <p class="texto-suave">WhatsApp</p>
              <strong>600 00 00 00</strong>
              <a class="boton boton--verde-borde boton--ancho" href="https://wa.me/34600000000"><?= t('Escribir') ?></a>
            </div>
            <div class="caja-blanca contacto-via">
              <span class="icono-marco"><span class="icono icono-correo" aria-hidden="true"></span></span>
              <p class="texto-suave"><?= t('Correo') ?></p>
              <strong>info@hermagas.es</strong>
              <a class="boton boton--borde boton--ancho" href="mailto:info@hermagas.es"><?= t('Enviar un correo') ?></a>
            </div>
          </div>
        </section>

        <section class="dos-columnas" aria-labelledby="titulo-escribanos" id="escribanos">
          <div>
            <h2 id="titulo-escribanos"><?= t('Escríbanos') ?></h2>
            <p class="texto-suave"><?= t('Cuéntenos qué necesita y le llamamos o le escribimos. Para pedir un precio cerrado, use mejor la cesta y «Solicitar presupuesto».') ?></p>
          </div>
          <form class="caja-blanca formulario" method="post" action="contacto.php#escribanos" data-validar data-servidor data-formulario="contacto">
            <?= campo_token() ?>
            <?= campo_trampa() ?>
            <p class="aviso" role="alert" hidden></p>
            <div class="campo">
              <label class="campo__etiqueta" for="co-nombre"><?= t('Nombre y apellidos*') ?></label>
              <input class="campo__control" id="co-nombre" name="nombre" type="text" required data-filtro="nombre" aria-describedby="co-nombre-error" maxlength="100" autocomplete="name" value="<?= e($yo['nombre'] ?? '') ?>">
              <p class="campo__error" id="co-nombre-error"></p>
            </div>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="co-correo"><?= t('Correo electrónico*') ?></label>
                <input class="campo__control" id="co-correo" name="email" type="email" required data-filtro="correo" aria-describedby="co-correo-error" maxlength="120" autocomplete="email" value="<?= e($yo['login'] ?? '') ?>">
                <p class="campo__error" id="co-correo-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="co-telefono"><?= t('Teléfono') ?></label>
                <input class="campo__control" id="co-telefono" name="telefono" type="tel" data-filtro="telefono" aria-describedby="co-telefono-error" maxlength="20" inputmode="tel" autocomplete="tel">
                <p class="campo__error" id="co-telefono-error"></p>
              </div>
            </div>
            <div class="campo">
              <label class="campo__etiqueta" for="co-mensaje"><?= t('Mensaje*') ?></label>
              <textarea class="campo__control" id="co-mensaje" name="mensaje" rows="5" required maxlength="2000" data-filtro="mensaje" aria-describedby="co-mensaje-error"></textarea>
              <p class="campo__error" id="co-mensaje-error"></p>
            </div>
            <div class="campo">
              <label class="opcion">
                <input id="co-privacidad" name="privacidad" type="checkbox" value="si" required data-filtro="casilla" aria-describedby="co-privacidad-error">
                <span><?= t('He leído y acepto la') ?> <a href="legal.php"><?= t('política de privacidad') ?></a>*</span>
              </label>
              <p class="campo__error" id="co-privacidad-error"></p>
            </div>
            <button class="boton boton--naranja" type="submit"><?= t('Enviar mensaje') ?></button>
          </form>
        </section>

        <section class="dos-columnas dos-columnas--mapa" aria-labelledby="titulo-taller" id="taller">
          <!-- Mapa esquemático hecho con capas de CSS. Se cambiará por el mapa real cuando se tenga la dirección exacta. -->
          <div class="mapa">
            <a class="mapa__enlace" href="https://www.google.com/maps/search/?api=1&query=Pol%C3%ADgono+Industrial+La+Juaida+Almer%C3%ADa" target="_blank" rel="noopener"><?= t('Ver mapa más grande') ?> <span class="icono icono-externo" aria-hidden="true"></span></a>
            <div class="mapa__marcador">
              <span class="icono icono-ubicacion" aria-hidden="true"></span>
              <p><strong>Hermagas SL</strong> Pol. Ind. La Juaida, Almería</p>
            </div>
          </div>
          <div class="caja-blanca datos-taller">
            <h2 class="titulo-caja" id="titulo-taller"><?= t('Visítenos en el taller') ?></h2>
            <ul class="datos-taller">
              <li>
                <span class="icono-marco"><span class="icono icono-ubicacion" aria-hidden="true"></span></span>
                <p><strong><?= t('Dirección') ?></strong> <span><?= t('Pol. Ind. La Juaida') ?><br>Almería</span></p>
              </li>
              <li>
                <span class="icono-marco"><span class="icono icono-reloj" aria-hidden="true"></span></span>
                <p><strong><?= t('Horario') ?></strong> <span><?= t('Lunes a viernes: 8:00 a 14:00 y 16:00 a 18:00') ?><br><?= t('Sábados y festivos: cerrado') ?></span></p>
              </li>
            </ul>
            <a class="boton boton--naranja boton--ancho" href="https://www.google.com/maps/dir/?api=1&destination=Pol%C3%ADgono+Industrial+La+Juaida+Almer%C3%ADa" target="_blank" rel="noopener"><?= t('Cómo llegar al taller') ?></a>
            <p class="resumen__nota"><?= t('Se abre Google Maps con la ruta desde donde esté.') ?></p>
          </div>
        </section>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
