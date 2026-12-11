<?php
/* =====================================================================
   Hermagas SL : Compra y pago con tarjeta (SP7)

   Cómo funciona el pago (igual que con un TPV virtual de banco, tipo Redsys):

     1. TIENDA (cesta-datos.php): con la cesta, la entrega y los datos ya
        comprobados, prepara el pago: una referencia única y el importe,
        que se calcula en el servidor (nunca se fía del navegador).
     2. PASARELA (pasarela/index.php): es «el banco». Pide la tarjeta,
        la comprueba y decide si el pago se acepta o se deniega. Hermagas
        nunca ve el número completo de la tarjeta: la pasarela solo le
        devuelve las 4 últimas cifras.
     3. RESPUESTA FIRMADA: la pasarela manda al navegador de vuelta a la
        tienda (cesta-pago.php) con el resultado y una FIRMA (HMAC-SHA256
        con una clave secreta que solo conocen el banco y la tienda). Si
        alguien cambia «denegado» por «aceptado» en la dirección, la firma
        ya no cuadra y la tienda lo rechaza.
     4. TIENDA (cesta-pago.php): comprueba la firma y, si el pago se ha
        aceptado, anota la venta en la base de datos en una transacción:
        datos + pedidos + datos_items + pagos (+ alquileres). Todo o nada.

   Aquí la pasarela es SIMULADA (está en nuestro propio servidor), porque
   un TPV real exige un contrato con un banco. El protocolo es el mismo.
   ===================================================================== */

/* Clave secreta compartida por la tienda y la pasarela (php/config.php;
   en el hosting, otra distinta en config.local.php) */
function clave_pasarela(): string
{
  global $CONFIG;
  return $CONFIG['pasarela_clave'];
}

/* Firma de la respuesta de la pasarela: depende de todos los datos que
   viajan por la dirección, así que cambiar cualquiera la invalida */
function firma_pago(string $referencia, string $resultado, string $ultimos4): string
{
  return hash_hmac('sha256', "$referencia|$resultado|$ultimos4", clave_pasarela());
}

/* ---------- Paso 1: preparar el pago ---------- */

/* Guarda en la sesión el pago pendiente y devuelve su referencia.
   $pago: ['tipo' => 'compra'|'presupuesto', 'importe' => 1349.15, ...datos del pedido] */
function preparar_pago(array $pago): string
{
  $pago['referencia'] = 'HG' . date('ymdHis') . strtoupper(bin2hex(random_bytes(2)));
  $_SESSION['pago'] = $pago;
  return $pago['referencia'];
}

function pago_pendiente(): ?array
{
  return $_SESSION['pago'] ?? null;
}

/* ---------- Paso 2: la pasarela ---------- */

/* Tarjetas de prueba de la pasarela simulada (las de Redsys en pruebas):
   esta se deniega siempre, para poder probar el caso de pago rechazado */
const TARJETA_DENEGADA = '4000000000000002';

/* Algoritmo de Luhn: la última cifra de una tarjeta es de control.
   Detecta casi todos los errores al teclear (una cifra cambiada o dos
   cifras seguidas cambiadas de orden). */
function luhn_correcto(string $numero): bool
{
  $suma = 0;
  $doblar = false;
  for ($i = strlen($numero) - 1; $i >= 0; $i--) {
    $cifra = (int) $numero[$i];
    if ($doblar) {
      $cifra *= 2;
      if ($cifra > 9) $cifra -= 9;
    }
    $suma += $cifra;
    $doblar = !$doblar;
  }
  return $suma % 10 === 0;
}

/* ---------- Paso 4: anotar la venta ---------- */

/* Crea el pedido (todo o nada) y devuelve su número.
   $pago: el pago pendiente de la sesión; $ultimos4: los que da la pasarela. */
function registrar_venta(array $pago, string $ultimos4): int
{
  return en_transaccion(function (PDO $pdo) use ($pago, $ultimos4) {
    $d = $pago['datos'];
    $e = $pago['entrega'];
    ejecutar(
      "INSERT INTO datos (tipo, cliente_id, estado, nombre_contacto, empresa, telefono, email, municipio_obra,
                          entrega, entrega_direccion, entrega_municipio, entrega_cp, entrega_provincia, importe)
       VALUES ('pedido', ?, 'pagado', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
      [$pago['cliente_id'], $d['nombre_contacto'], $d['empresa'] ?: null, $d['telefono'], $d['email'],
       $e['entrega_municipio'] ?: null, $e['entrega'], $e['entrega_direccion'] ?: null, $e['entrega_municipio'] ?: null,
       $e['entrega_cp'] ?: null, $e['entrega_provincia'] ?: null, $pago['importe']]);
    $pedido = (int) $pdo->lastInsertId();

    ejecutar(
      'INSERT INTO pedidos (id, origen, presupuesto_id, nif_cif, direccion_facturacion, referencia_pago, fecha_pago)
       VALUES (?, ?, ?, ?, ?, ?, NOW())',
      [$pedido, $pago['tipo'], $pago['presupuesto_id'] ?? null, $d['nif_cif'], $d['direccion_facturacion'], $pago['referencia']]);

    /* Artículos: en una compra, los de la cesta con su precio de ahora;
       en un presupuesto aceptado, los del presupuesto */
    if ($pago['tipo'] === 'compra') {
      foreach ($pago['lineas'] as $l) {
        ejecutar(
          'INSERT INTO datos_items (dato_id, maquina_id, servicio_id, tarifa_id, fecha_inicio, fecha_fin, origen, destino, detalle, importe_linea)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
          [$pedido, $l['maquina_id'], $l['servicio_id'], $l['tarifa_id'], $l['fecha_inicio'], $l['fecha_fin'],
           $l['origen'], $l['destino'], $l['detalle'], $l['importe']]);
      }
    } else {
      ejecutar(
        'INSERT INTO datos_items (dato_id, maquina_id, servicio_id, tarifa_id, fecha_inicio, fecha_fin, origen, destino, detalle, importe_linea)
         SELECT ?, maquina_id, servicio_id, tarifa_id, fecha_inicio, fecha_fin, origen, destino, detalle, importe_linea
           FROM datos_items WHERE dato_id = ?',
        [$pedido, $pago['presupuesto_id']]);
      ejecutar("UPDATE datos SET estado = 'aceptado' WHERE id = ? AND tipo = 'presupuesto'", [$pago['presupuesto_id']]);
    }

    /* Cada máquina alquilada queda reservada en «Alquileres de clientes» */
    ejecutar(
      "INSERT INTO alquileres (pedido_id, item_id, estado)
       SELECT ?, id, 'reservado' FROM datos_items
        WHERE dato_id = ? AND maquina_id IS NOT NULL AND fecha_inicio IS NOT NULL",
      [$pedido, $pedido]);

    ejecutar("INSERT INTO pagos (dato_id, cliente_id, importe, resultado, referencia, ultimos4) VALUES (?, ?, ?, 'aceptado', ?, ?)",
             [$pedido, $pago['cliente_id'], $pago['importe'], $pago['referencia'], $ultimos4]);
    return $pedido;
  });
}

/* Un pago denegado también se anota (sin pedido), para que el
   Administrador pueda ver los intentos fallidos */
function registrar_pago_denegado(array $pago, string $ultimos4, string $motivo): void
{
  ejecutar("INSERT INTO pagos (dato_id, cliente_id, importe, resultado, motivo, referencia, ultimos4) VALUES (NULL, ?, ?, 'denegado', ?, ?, ?)",
           [$pago['cliente_id'], $pago['importe'], $motivo, $pago['referencia'], $ultimos4]);
}

/* ---------- Resumen de la compra (lateral de Entrega y Datos) ---------- */

function resumen_compra(array $lineas): string
{
  $total = cesta_total($lineas);
  $html = '<section class="caja-blanca resumen" aria-labelledby="titulo-resumen">' . "\n"
        . '              <h2 id="titulo-resumen">' . t('Resumen') . "</h2>\n"
        . '              <dl class="resumen__lineas">' . "\n";
  foreach ($lineas as $l) {
    $html .= '                <div><dt>' . e($l['nombre']) . '</dt><dd>' . e(euros($l['importe'])) . "</dd></div>\n";
  }
  $html .= '                <div><dt>' . t('Transporte a la obra') . '</dt><dd class="resumen__incluido">' . t('Incluido') . "</dd></div>\n"
         . "              </dl>\n"
         . '              <p class="resumen__total">' . t('Total') . ' <strong>' . e(euros($total)) . "</strong></p>\n"
         . '              <p class="resumen__nota">' . t('IVA incluido ({sin} sin IVA).', ['sin' => euros(round($total / 1.21, 2))]) . "</p>\n"
         . '            </section>';
  return $html;
}

/* Las líneas de la cesta, si se pueden comprar online. Si la cesta está
   vacía o tiene algo «a consultar», se vuelve a la cesta: eso solo se
   puede pedir con presupuesto. */
function lineas_compra(): array
{
  $lineas = cesta_lineas(idioma());
  if (!$lineas) {
    avisar('Su cesta está vacía.', 'error');
    redirigir('cesta.php');
  }
  if (cesta_hay_consultar($lineas)) {
    avisar('Hay artículos con precio a consultar: solo puede solicitar presupuesto.', 'error');
    redirigir('cesta.php');
  }
  return $lineas;
}
