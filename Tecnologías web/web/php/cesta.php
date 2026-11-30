<?php
/* =====================================================================
   Hermagas SL · Cesta de la compra
   La cesta vive en la SESIÓN del visitante ($_SESSION['cesta']): no hace
   falta haber entrado para llenarla, y se conserva al entrar o al salir.
   Solo pasa a la base de datos cuando se envía (solicitud de presupuesto
   o, en la fase 5, compra).

   Qué se guarda de cada artículo: solo QUÉ ha elegido el visitante (qué
   máquina o servicio, compra o alquiler, fechas...), nunca el precio. El
   precio se calcula siempre de nuevo con la base de datos al enseñar la
   cesta, para que nadie pueda cambiarlo y para que, si el administrador
   cambia una tarifa, la cesta enseñe la nueva.

       $_SESSION['cesta'] = [
         ['clave' => 'a1b2c3d4', 'tipo' => 'maquina', 'id' => 1, 'opcion' => 'alquiler',
          'fecha_inicio' => '2026-12-01', 'fecha_fin' => '2026-12-05'],
         ['clave' => 'e5f6a7b8', 'tipo' => 'servicio', 'servicio' => 'reparacion_montaje',
          'detalle' => 'La plataforma no sube...'],
       ];

   «clave» identifica cada artículo para poder quitarlo aunque cambie el
   orden. cesta_lineas() necesita php/catalogo.php (lo carga la página).
   ===================================================================== */

const CESTA_MAXIMO = 20;   // artículos como mucho

/* Foto y nombre de la etiqueta de cada servicio en la cesta */
const FOTOS_SERVICIO = [
  'elevacion_operador' => 'grua-con-operador.jpg',
  'transporte'         => 'transporte.jpg',
  'reparacion_montaje' => 'taller.jpg',
];
const PAGINAS_SERVICIO = [
  'elevacion_operador' => 'servicio-elevacion.php',
  'transporte'         => 'servicio-transporte.php',
  'reparacion_montaje' => 'servicio-reparacion.php',
];

function cesta(): array
{
  return $_SESSION['cesta'] ?? [];
}

function cesta_cuenta(): int
{
  return count(cesta());
}

/* Añade un artículo. Devuelve false si la cesta ya está llena. */
function cesta_anadir(array $articulo): bool
{
  $cesta = cesta();
  if (count($cesta) >= CESTA_MAXIMO) return false;
  $articulo['clave'] = bin2hex(random_bytes(4));
  $cesta[] = $articulo;
  $_SESSION['cesta'] = $cesta;
  return true;
}

function cesta_quitar(string $clave): void
{
  $_SESSION['cesta'] = array_values(array_filter(cesta(), fn ($a) => $a['clave'] !== $clave));
}

function cesta_vaciar(): void
{
  unset($_SESSION['cesta']);
}

/* Días de un alquiler, contando el primero y el último: del 1 al 5 son 5 */
function dias_entre(string $desde, string $hasta): int
{
  return (int) ((strtotime($hasta) - strtotime($desde)) / 86400) + 1;
}

function texto_dias(string $desde, string $hasta): string
{
  $dias = dias_entre($desde, $hasta);
  return t($dias === 1 ? 'del {desde} al {hasta} (1 día)' : 'del {desde} al {hasta} ({n} días)',
           ['desde' => fecha($desde), 'hasta' => fecha($hasta), 'n' => $dias]);
}

/* Las líneas de la cesta listas para enseñar y para guardar: cada artículo
   con su nombre, foto, textos y su importe calculado con los precios de
   la base de datos. importe = null significa «Precio: consultar».
   Si una máquina o servicio ya no está publicado, se quita de la cesta. */
function cesta_lineas(string $idioma): array
{
  $maquinas = array_column(maquinas($idioma), null, 'id');
  $servicios = servicios($idioma);
  $lineas = [];
  $validos = [];

  foreach (cesta() as $a) {
    $l = ['clave' => $a['clave'], 'maquina_id' => null, 'servicio_id' => null, 'tarifa_id' => null,
          'fecha_inicio' => $a['fecha_inicio'] ?? null, 'fecha_fin' => $a['fecha_fin'] ?? null,
          'origen' => $a['origen'] ?? null, 'destino' => $a['destino'] ?? null, 'detalle' => $a['detalle'] ?? null,
          'importe' => null, 'unitario' => '', 'consultar' => ''];

    if ($a['tipo'] === 'maquina') {
      $m = $maquinas[$a['id']] ?? null;
      if (!$m) continue;   // ya no está publicada
      $l += ['nombre' => $m['nombre'], 'foto' => $m['foto'], 'enlace' => 'maquina.php?maquina=' . $m['direccion']];
      $l['maquina_id'] = $m['id'];
      if ($a['opcion'] === 'alquiler' && !$m['precio_consultar'] && $m['precio_alquiler_dia'] !== null) {
        $l['etiqueta'] = [t('Alquiler'), 'etiqueta--naranja'];
        $l['dato'] = t('Alquiler') . ', ' . texto_dias($a['fecha_inicio'], $a['fecha_fin']);
        $l['importe'] = round($m['precio_alquiler_dia'] * dias_entre($a['fecha_inicio'], $a['fecha_fin']), 2);
        $l['unitario'] = t('{precio} / día IVA incl.', ['precio' => euros($m['precio_alquiler_dia'])]);
      } elseif ($a['opcion'] === 'compra' && !$m['precio_consultar'] && $m['precio_venta'] !== null) {
        $l['etiqueta'] = [t('Compra'), 'etiqueta--marino'];
        $l['dato'] = t('Compra') . ', ' . t(ESTADOS[$m['estado']]) . ', ' . $m['anio'];
        $l['importe'] = $m['precio_venta'];
        $l['unitario'] = t('IVA incl.');
      } else {
        /* Precio a medida: compra o alquiler se habla en el presupuesto */
        $l['etiqueta'] = [t('A consultar'), 'etiqueta--marino'];
        $l['dato'] = t(ESTADOS[$m['estado']]) . ', ' . $m['anio'];
        $l['consultar'] = t('Precio a medida');
      }
    } else {
      $s = $servicios[$a['servicio']] ?? null;
      if (!$s) continue;
      $l += ['nombre' => $s['nombre'], 'foto' => FOTOS_SERVICIO[$a['servicio']], 'enlace' => PAGINAS_SERVICIO[$a['servicio']],
             'etiqueta' => [t('Servicio'), 'etiqueta--azul']];
      $l['servicio_id'] = (int) $s['id'];
      if ($a['servicio'] === 'elevacion_operador') {
        $tarifa = $s['tarifas'][$a['opcion'] . '_dia'] ?? null;
        if (!$tarifa) continue;
        $l['tarifa_id'] = (int) $tarifa['id'];
        $l['dato'] = t($a['opcion'] === 'con_operador' ? 'Con operador' : 'Sin operador') . ', ' . texto_dias($a['fecha_inicio'], $a['fecha_fin']);
        $l['importe'] = round($tarifa['tarifa'] * dias_entre($a['fecha_inicio'], $a['fecha_fin']), 2);
        $l['unitario'] = t('{precio} / día IVA incl.', ['precio' => euros($tarifa['tarifa'])]);
      } elseif ($a['servicio'] === 'transporte') {
        /* El precio depende de los kilómetros, que la web no calcula:
           se trata como «a consultar» y se cierra en el presupuesto */
        $minimo = $s['tarifas']['minimo_trayecto']['tarifa'] ?? null;
        $l['dato'] = t('De {origen} a {destino}, el {fecha}', ['origen' => $a['origen'], 'destino' => $a['destino'], 'fecha' => fecha($a['fecha_inicio'])]);
        $l['consultar'] = $minimo !== null ? t('Según los km, desde {precio}', ['precio' => euros($minimo)]) : t('Según los km');
      } else {
        $l['dato'] = mb_strimwidth($a['detalle'], 0, 90, '…');
        $l['consultar'] = t('Según la avería');
      }
    }
    $lineas[] = $l;
    $validos[] = $a;
  }

  if (count($validos) !== count(cesta())) $_SESSION['cesta'] = $validos;
  return $lineas;
}

/* Textos de los estados de una máquina (como ESTADOS_MAQUINA de datos.js) */
const ESTADOS = ['nueva' => 'Nueva', 'segunda_mano_revisada' => 'Segunda mano revisada'];

/* Suma de las líneas con precio; las de «consultar» no cuentan */
function cesta_total(array $lineas): float
{
  return round(array_sum(array_map(fn ($l) => $l['importe'] ?? 0, $lineas)), 2);
}

function cesta_hay_consultar(array $lineas): bool
{
  foreach ($lineas as $l) if ($l['importe'] === null) return true;
  return false;
}
