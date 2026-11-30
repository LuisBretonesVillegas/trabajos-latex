<?php
/* =====================================================================
   Página: cesta-anadir.php
   No se ve nunca: recibe el formulario «Añadir a la cesta» de la ficha de
   una máquina (maquina.php) o de un servicio (servicio-*.php), lo
   comprueba y guarda el artículo en la cesta (php/cesta.php). Después
   manda a la cesta o, si algo está mal, de vuelta a la ficha con el aviso.

   Lo que se comprueba aquí, aunque el navegador ya lo haya hecho:
   - que la petición traiga el token (CSRF) y sea POST;
   - que la máquina o el servicio existan y estén publicados;
   - que la opción elegida exista para esa máquina (no se puede alquilar
     una máquina que solo se vende) y las fechas o textos que pida.
   ===================================================================== */

require __DIR__ . '/php/arranque.php';
require __DIR__ . '/php/catalogo.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirigir('cesta.php');

$tipo = campo('tipo');
$volver = 'maquinaria.php';

/* Si algo falla: aviso en la ficha de la que venía, y no se añade nada */
function no_anadir(string $volver, string $mensaje): void
{
  avisar($mensaje, 'error', 'anadir');
  redirigir($volver);
}

if (!token_valido()) no_anadir($volver, 'La página ha caducado. Vuelva a intentarlo.');

$articulo = null;

if ($tipo === 'maquina') {
  $id = (int) campo('maquina_id');
  $maquina = array_column(maquinas(idioma()), null, 'id')[$id] ?? null;
  if (!$maquina) no_anadir($volver, 'Esa máquina ya no está disponible.');
  $volver = 'maquina.php?maquina=' . $maquina['direccion'];

  $opcion = campo('opcion');
  $consultar = $maquina['precio_consultar'];
  if ($consultar) {
    $opcion = 'consultar';   // sin precio: ni compra ni alquiler, se pide presupuesto
  } elseif ($opcion === 'compra' && $maquina['precio_venta'] !== null) {
    // compra: sin fechas
  } elseif ($opcion === 'alquiler' && $maquina['precio_alquiler_dia'] !== null) {
    [$datos, $errores] = validar([
      'fecha_inicio' => 'fecha',
      'fecha_fin'    => ['fecha', 'desde' => 'fecha_inicio'],
    ]);
    if ($errores) no_anadir($volver, reset($errores));
  } else {
    no_anadir($volver, 'Elija compra o alquiler.');
  }
  $articulo = ['tipo' => 'maquina', 'id' => $id, 'opcion' => $opcion];
  if ($opcion === 'alquiler') $articulo += $datos;

} elseif ($tipo === 'servicio') {
  $clave = campo('servicio');
  $servicio = servicios(idioma())[$clave] ?? null;
  if (!$servicio) no_anadir('servicios.php', 'Ese servicio ya no está disponible.');
  $volver = PAGINAS_SERVICIO[$clave];

  if ($clave === 'elevacion_operador') {
    $opcion = campo('opcion');
    if (!in_array($opcion, ['con_operador', 'sin_operador'], true)) no_anadir($volver, 'Elija con operador o sin él.');
    [$datos, $errores] = validar([
      'fecha_inicio' => 'fecha',
      'fecha_fin'    => ['fecha', 'desde' => 'fecha_inicio'],
    ]);
    $articulo = ['opcion' => $opcion];
  } elseif ($clave === 'transporte') {
    [$datos, $errores] = validar(['origen' => 'texto', 'destino' => 'texto', 'fecha_inicio' => 'fecha']);
    foreach (['origen', 'destino'] as $c) {
      if (!isset($errores[$c]) && mb_strlen($datos[$c]) > 120) $errores[$c] = 'El texto no puede tener más de 120 caracteres.';
    }
    $articulo = [];
  } else {
    [$datos, $errores] = validar(['detalle' => 'mensaje']);
    if (!isset($errores['detalle']) && mb_strlen($datos['detalle']) > 300) $errores['detalle'] = 'La descripción no puede tener más de 300 caracteres.';
    $articulo = [];
  }
  if ($errores) no_anadir($volver, reset($errores));
  $articulo = ['tipo' => 'servicio', 'servicio' => $clave] + $articulo + $datos;

} else {
  redirigir('cesta.php');
}

if (!cesta_anadir($articulo)) {
  no_anadir($volver, t('La cesta está llena ({n} artículos como mucho). Envíe o vacíe la que tiene.', ['n' => CESTA_MAXIMO]));
}
avisar('Añadido a la cesta.');
redirigir('cesta.php');
