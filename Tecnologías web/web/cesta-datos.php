<?php
/* Página: cesta-datos.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Paso 3 de la compra: datos de contacto y de facturación. Al pulsar
   «Pagar» se prepara el pago (php/compra.php) y se va a la pasarela. */
require RAIZ . '/php/catalogo.php';
require RAIZ . '/php/compra.php';
$lineas = lineas_compra();
if (empty($_SESSION['compra']['entrega'])) redirigir('cesta-entrega.php');   // falta el paso 2
$total = cesta_total($lineas);

/* Si ha entrado como cliente, el formulario sale ya relleno con sus datos */
$u = usuario();
$cliente = $u && $u['rol'] === 'cliente'
  ? consultar_una('SELECT c.razon_social, c.cif, c.contacto, c.telefono, u.login FROM clientes c JOIN usuarios u ON u.id = c.id WHERE c.id = ?', [$u['id']])
  : null;
$previo = $_SESSION['compra']['datos'] ?? [
  'nombre_contacto' => $cliente['contacto'] ?? '', 'empresa' => $cliente['razon_social'] ?? '', 'telefono' => $cliente['telefono'] ?? '',
  'email' => $cliente['login'] ?? '', 'nif_cif' => $cliente['cif'] ?? '', 'direccion_facturacion' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!token_valido() || es_robot()) {
    rechazar('datos', [], [], 'La página ha caducado. Vuelva a intentarlo.');
  } else {
    [$datos, $errores] = validar([
      'nombre_contacto'       => 'nombre',
      'empresa'               => ['razon', 'opcional' => true],
      'telefono'              => 'telefono',
      'email'                 => 'correo',
      'nif_cif'               => 'cif',
      'direccion_facturacion' => ['texto', 'maximo' => 200, 'falta' => 'Escriba la dirección de facturación.'],
      'privacidad'            => 'casilla',
    ]);
    if ($errores) {
      rechazar('datos', $datos, $errores);
    } else {
      $_SESSION['compra']['datos'] = $datos;
      /* El importe sale de la cesta calculada en el servidor, no del formulario */
      $referencia = preparar_pago([
        'tipo'       => 'compra',
        'importe'    => $total,
        'cliente_id' => $cliente ? $u['id'] : null,
        'datos'      => $datos,
        'entrega'    => $_SESSION['compra']['entrega'],
        'lineas'     => $lineas,
      ]);
      redirigir('pasarela/index.php?referencia=' . urlencode($referencia));
    }
  }
}

$pagina = [
  'titulo'      => t('Datos de la compra | Hermagas SL'),
  'descripcion' => t('Cesta de Hermagas, paso 3: datos de contacto y de facturación.'),
  'marco'       => 'sitio',
  'pagina'      => 'cesta',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main class="interior" id="contenido">
    <div class="contenedor">

        <!-- Barra de pasos de la compra -->
        <ol class="pasos" aria-label="<?= t('Pasos de la compra') ?>">
          <li class="pasos__hecho"><span class="solo-lectores"><?= t('Hecho:') ?> </span><span><?= t('Cesta') ?></span></li>
          <li class="pasos__hecho"><span class="solo-lectores"><?= t('Hecho:') ?> </span><span><?= t('Entrega') ?></span></li>
          <li aria-current="step"><span><?= t('Datos') ?></span></li>
          <li><span><?= t('Pago') ?></span></li>
        </ol>

      <form class="cesta" method="post" data-validar data-servidor data-formulario="datos">
        <?= campo_token() ?>
        <?= campo_trampa() ?>
        <div class="caja-blanca formulario">
          <div>
            <h1 class="titulo-caja"><?= t('Sus datos') ?></h1>
            <p class="texto-suave"><?= t('Para la factura y para avisarle de la entrega. * Campo obligatorio.') ?></p>
          </div>
          <p class="aviso" role="alert" hidden></p>

          <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="datos-nombre"><?= t('Nombre y apellidos*') ?></label>
                <input class="campo__control" id="datos-nombre" name="nombre_contacto" value="<?= e($previo['nombre_contacto']) ?>" type="text" required
                       data-filtro="nombre" aria-describedby="datos-nombre-error" maxlength="100" autocomplete="name">
                <p class="campo__error" id="datos-nombre-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="datos-empresa"><?= t('Empresa') ?></label>
                <input class="campo__control" id="datos-empresa" name="empresa" value="<?= e($previo['empresa']) ?>" type="text"
                       data-filtro="razon" aria-describedby="datos-empresa-error" maxlength="150" autocomplete="organization">
                <p class="campo__error" id="datos-empresa-error"></p>
              </div>
          </div>
          <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="datos-telefono"><?= t('Teléfono*') ?></label>
                <input class="campo__control" id="datos-telefono" name="telefono" value="<?= e($previo['telefono']) ?>" type="tel" required
                       data-filtro="telefono" aria-describedby="datos-telefono-error" maxlength="20" inputmode="tel" autocomplete="tel" placeholder="600 12 34 56">
                <p class="campo__error" id="datos-telefono-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="datos-correo"><?= t('Correo electrónico*') ?></label>
                <input class="campo__control" id="datos-correo" name="email" value="<?= e($previo['email']) ?>" type="email" required
                       data-filtro="correo" aria-describedby="datos-correo-error" maxlength="120" inputmode="email" autocomplete="email">
                <p class="campo__error" id="datos-correo-error"></p>
              </div>
          </div>
          <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="datos-nif"><?= t('NIF o CIF*') ?></label>
                <input class="campo__control" id="datos-nif" name="nif_cif" value="<?= e($previo['nif_cif']) ?>" type="text" required
                       data-filtro="cif" aria-describedby="datos-nif-error" maxlength="15" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="B04123451">
                <p class="campo__error" id="datos-nif-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="datos-facturacion"><?= t('Dirección de facturación*') ?></label>
                <input class="campo__control" id="datos-facturacion" name="direccion_facturacion" value="<?= e($previo['direccion_facturacion']) ?>" type="text" required
                       data-filtro="texto" aria-describedby="datos-facturacion-error" maxlength="200" autocomplete="street-address" data-falta="Escriba la dirección de facturación.">
                <p class="campo__error" id="datos-facturacion-error"></p>
              </div>
          </div>
            <div class="campo">
              <label class="opcion">
                <input id="datos-privacidad" name="privacidad" type="checkbox" value="si" required
                       data-filtro="casilla" aria-describedby="datos-privacidad-error">
                <span><?= t('He leído y acepto la') ?> <a href="legal.php#privacidad"><?= t('política de privacidad') ?></a>*</span>
              </label>
              <p class="campo__error" id="datos-privacidad-error"></p>
            </div>
          <p class="formulario__legal"><?= t('Información básica de protección de datos. Responsable: Hermagas SL. Finalidad: gestionar su pedido y su factura. Derechos: acceso, rectificación y supresión, como se explica en la política de privacidad.') ?></p>
          <p class="nota nota--azul"><span class="icono icono-candado" aria-hidden="true"></span> <?= t('Paso 4, pago: al pulsar «Pagar» irá a la pasarela segura del banco para pagar con tarjeta. Hermagas no ve ni guarda los datos de su tarjeta.') ?></p>
        </div>

        <aside class="cesta__lateral" aria-label="<?= t('Resumen de la compra') ?>">
            <?= resumen_compra($lineas) ?>
          <div class="cesta__botones cesta__botones--fila">
            <a class="boton boton--borde" href="cesta-entrega.php"><?= t('Atrás') ?></a>
            <button class="boton boton--naranja" type="submit"><?= t('Pagar {importe}', ['importe' => euros($total)]) ?></button>
          </div>
          <ul class="cesta__garantias">
            <li><span class="icono icono-candado" aria-hidden="true"></span> <?= t('Pago seguro con tarjeta en la pasarela del banco') ?></li>
          </ul>
        </aside>
      </form>

    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
