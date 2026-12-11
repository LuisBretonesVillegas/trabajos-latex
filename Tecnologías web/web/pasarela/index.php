<?php
/* =====================================================================
   Hermagas SL : Pasarela de pago SIMULADA (hace el papel del banco)
   En una tienda real esta página es del banco (Redsys, Stripe...) y está
   en SU dominio: la tienda nunca recibe el número de la tarjeta. Aquí se
   simula en nuestro servidor para poder programar y probar todo el
   proceso sin contrato con un banco (decisión del grupo, 23/11/2026).

   Lo que hace (ver el protocolo completo en php/compra.php):
     1. enseña el comercio, el importe y la referencia del pago pendiente;
     2. pide la tarjeta y la comprueba (Luhn, caducidad, CVV);
     3. acepta o deniega el pago, y devuelve al cliente a la tienda
        (cesta-pago.php) con el resultado FIRMADO. El número de la tarjeta
        no se guarda en ningún sitio: solo viajan sus 4 últimas cifras.

   Tarjetas de prueba: 4548 8120 4940 0004 (se acepta) y
   4000 0000 0000 0002 (se deniega). Cualquier caducidad futura y CVV 123.
   ===================================================================== */

require __DIR__ . '/../php/arranque.php';
require RAIZ . '/php/compra.php';
$base = '../';

$pago = pago_pendiente();
$referencia = parametro('referencia');
$valido = $pago && hash_equals($pago['referencia'], $referencia);

/* Devuelve el cliente a la tienda con el resultado firmado */
function volver_a_tienda(string $referencia, string $resultado, string $ultimos4 = ''): void
{
  redirigir('../cesta-pago.php?' . http_build_query([
    'referencia' => $referencia, 'resultado' => $resultado, 'ultimos4' => $ultimos4,
    'firma' => firma_pago($referencia, $resultado, $ultimos4),
  ]));
}

if ($valido && $_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!token_valido()) {
    rechazar('tarjeta', [], [], 'La página ha caducado. Vuelva a intentarlo.');
  } elseif (campo('accion') === 'cancelar') {
    volver_a_tienda($referencia, 'cancelado');
  } else {
    [$datos, $errores] = validar([
      'titular'   => 'nombre',
      'numero'    => 'tarjeta',
      'caducidad' => 'caducidad',
      'cvv'       => 'cvv',
    ]);
    if ($errores) {
      unset($datos['numero'], $datos['cvv']);   // los datos de la tarjeta no se devuelven a la página
      rechazar('tarjeta', $datos, $errores);
    } else {
      $ultimos4 = substr($datos['numero'], -4);
      /* El «banco» decide. En la simulación se deniega solo la tarjeta de prueba de pago rechazado. */
      volver_a_tienda($referencia, $datos['numero'] === TARJETA_DENEGADA ? 'denegado' : 'aceptado', $ultimos4);
    }
  }
}

$pagina = [
  'titulo'      => t('Pago seguro con tarjeta | Pasarela de pago'),
  'descripcion' => '',
  'marco'       => 'suelta',
  'pagina'      => 'pasarela',
  'seccion'     => '',
  'guiones'     => ['validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main class="acceso pasarela" id="contenido">
    <div class="acceso__columnas acceso__columnas--una">
    <section class="acceso__caja formulario pasarela__caja">
      <p class="pasarela__banco"><span class="icono icono-candado" aria-hidden="true"></span> <?= t('Pasarela de pago segura') ?> <small><?= t('Simulación para pruebas: no se cobra nada') ?></small></p>
<?php if (!$valido): ?>
      <h1 class="titulo-caja"><?= t('No hay ningún pago pendiente') ?></h1>
      <p><?= t('El pago ha caducado o ya se ha hecho. Vuelva a la tienda y repita la compra desde la cesta.') ?></p>
      <p><a class="boton boton--naranja" href="../cesta.php"><?= t('Volver a la cesta') ?></a></p>
<?php else: ?>
      <dl class="pasarela__datos">
        <div><dt><?= t('Comercio') ?></dt><dd>Hermagas SL</dd></div>
        <div><dt><?= t('Referencia') ?></dt><dd><?= e($pago['referencia']) ?></dd></div>
        <div><dt><?= t('Importe') ?></dt><dd><strong><?= e(euros($pago['importe'])) ?></strong></dd></div>
      </dl>

      <form method="post" data-validar data-servidor data-formulario="tarjeta" autocomplete="on">
        <?= campo_token() ?>
        <h1 class="titulo-caja"><?= t('Pague con su tarjeta') ?></h1>
        <p class="aviso" role="alert" hidden></p>
        <div class="campo">
          <label class="campo__etiqueta" for="tarjeta-titular"><?= t('Titular de la tarjeta*') ?></label>
          <input class="campo__control" id="tarjeta-titular" name="titular" type="text" required data-filtro="nombre"
                 aria-describedby="tarjeta-titular-error" maxlength="100" autocomplete="cc-name">
          <p class="campo__error" id="tarjeta-titular-error"></p>
        </div>
        <div class="campo">
          <label class="campo__etiqueta" for="tarjeta-numero"><?= t('Número de la tarjeta*') ?></label>
          <input class="campo__control" id="tarjeta-numero" name="numero" type="text" required data-filtro="tarjeta"
                 aria-describedby="tarjeta-numero-error" maxlength="23" inputmode="numeric" autocomplete="cc-number" placeholder="4548 8120 4940 0004">
          <p class="campo__error" id="tarjeta-numero-error"></p>
        </div>
        <div class="formulario__fila">
          <div class="campo">
            <label class="campo__etiqueta" for="tarjeta-caducidad"><?= t('Caducidad (MM/AA)*') ?></label>
            <input class="campo__control" id="tarjeta-caducidad" name="caducidad" type="text" required data-filtro="caducidad"
                   aria-describedby="tarjeta-caducidad-error" maxlength="5" inputmode="numeric" autocomplete="cc-exp" placeholder="12/28">
            <p class="campo__error" id="tarjeta-caducidad-error"></p>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="tarjeta-cvv"><?= t('CVV*') ?></label>
            <input class="campo__control" id="tarjeta-cvv" name="cvv" type="password" required data-filtro="cvv"
                   aria-describedby="tarjeta-cvv-error" maxlength="4" inputmode="numeric" autocomplete="cc-csc" placeholder="123">
            <p class="campo__ayuda"><?= t('Las 3 cifras del dorso de la tarjeta.') ?></p>
            <p class="campo__error" id="tarjeta-cvv-error"></p>
          </div>
        </div>
        <div class="botones-caja">
          <button class="boton boton--naranja" type="submit"><?= t('Pagar {importe}', ['importe' => euros($pago['importe'])]) ?></button>
        </div>
      </form>
      <form method="post" class="pasarela__cancelar">
        <?= campo_token() ?>
        <input type="hidden" name="accion" value="cancelar">
        <button class="enlace-flecha" type="submit"><?= t('Cancelar y volver a la tienda') ?></button>
      </form>
      <p class="nota nota--azul pasarela__pruebas"><span class="icono icono-alerta" aria-hidden="true"></span>
        <?= t('Entorno de pruebas. Tarjeta que se acepta: 4548 8120 4940 0004. Tarjeta que se deniega: 4000 0000 0000 0002. Caducidad futura y CVV 123.') ?></p>
<?php endif; ?>
    </section>
    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
