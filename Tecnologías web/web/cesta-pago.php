<?php
/* =====================================================================
   Página: cesta-pago.php (no se ve: hace su trabajo y redirige)
   Aquí vuelve el cliente desde la pasarela de pago con el resultado:
       cesta-pago.php?referencia=HG...&resultado=aceptado&ultimos4=0004&firma=...
   1. Se comprueba la FIRMA: si alguien ha tocado la dirección (por
      ejemplo, ha cambiado «denegado» por «aceptado»), no cuadra y se para.
   2. Se comprueba que la referencia es la del pago pendiente de ESTA
      sesión, y se olvida en seguida: así no se puede anotar dos veces
      la misma venta recargando la página.
   3. Aceptado: se anota la venta (php/compra.php) y se va a «Gracias».
      Denegado: se anota el intento y se vuelve a los datos para repetir.
      Cancelado: se vuelve a los datos sin anotar nada.
   ===================================================================== */

require __DIR__ . '/php/arranque.php';
require RAIZ . '/php/catalogo.php';
require RAIZ . '/php/compra.php';

$referencia = parametro('referencia');
$resultado  = parametro('resultado');
$ultimos4   = parametro('ultimos4');
$firma      = parametro('firma');
$pago = pago_pendiente();

/* Volver adonde se empezó a pagar: los datos de la compra o el presupuesto */
$vuelta = ($pago['tipo'] ?? '') === 'presupuesto' ? 'cliente/presupuesto.php?id=' . (int) $pago['presupuesto_id'] : 'cesta-datos.php';

if (!hash_equals(firma_pago($referencia, $resultado, $ultimos4), $firma)) {
  avisar('La respuesta del banco no es válida. No se ha cobrado nada: vuelva a intentarlo.', 'error');
  redirigir('cesta.php');
}
if (!$pago || !hash_equals($pago['referencia'], $referencia)) {
  avisar('Este pago ya se ha procesado o ha caducado.', 'error');
  redirigir('cesta.php');
}
unset($_SESSION['pago']);   // un pago se procesa una sola vez

if ($resultado === 'aceptado') {
  $pedido = registrar_venta($pago, $ultimos4);
  if ($pago['tipo'] === 'compra') {
    cesta_vaciar();
    unset($_SESSION['compra']);
  }
  $_SESSION['ultimo_pedido'] = ['numero' => $pedido, 'importe' => $pago['importe'], 'entrega' => $pago['entrega']['entrega']];
  redirigir('cesta-gracias.php');
}

if ($resultado === 'denegado') {
  registrar_pago_denegado($pago, $ultimos4, 'Denegado por el banco');
  avisar('El banco ha denegado el pago. No se ha cobrado nada: pruebe con otra tarjeta.', 'error');
} else {
  avisar('Ha cancelado el pago. No se ha cobrado nada.', 'error');
}
redirigir($vuelta);
