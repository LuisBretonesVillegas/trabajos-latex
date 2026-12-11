<?php
/* =====================================================================
   Hermagas SL : Capa de lógica del área del Cliente registrado (SP7)
   Presupuestos, pedidos y cuenta del cliente que ha entrado.

   SEGURIDAD: todas las consultas llevan «AND cliente_id = ?» con el id
   de la SESIÓN. Así, aunque alguien cambie el número en la dirección
   (presupuesto.php?id=16), solo puede ver lo suyo (evita el fallo IDOR:
   acceder a datos ajenos cambiando un identificador).

   Lo cargan las páginas de cliente/:  require RAIZ . '/php/cliente.php';
   ===================================================================== */

require_once RAIZ . '/php/catalogo.php';

/* Etiqueta de estado tal como la ve el cliente («Pendiente de su respuesta»...) */
const ESTADOS_CLIENTE = [
  'pendiente_hermagas'  => ['Pendiente de Hermagas', 'azul'],
  'pendiente_cliente'   => ['Pendiente de su respuesta', 'ambar'],
  'aceptado'            => ['Aceptado', 'verde'],
  'cerrado_sin_acuerdo' => ['Cerrado sin acuerdo', 'gris'],
  'pagado'              => ['Pagado', 'azul'],
  'en_preparacion'      => ['En preparación', 'ambar'],
  'entregado'           => ['Entregado', 'verde'],
  'reservado'           => ['Reservado', 'azul'],
  'en_curso'            => ['En curso', 'ambar'],
  'finalizado'          => ['Finalizado', 'gris'],
];

function etiqueta_cliente(string $estado): string
{
  [$texto, $color] = ESTADOS_CLIENTE[$estado] ?? [$estado, 'gris'];
  return '<span class="etiqueta etiqueta--' . $color . '">' . e(t($texto)) . '</span>';
}

/* Artículos de un presupuesto o pedido, listos para enseñar:
   nombre, foto, una línea de detalle y su importe (null si «a consultar») */
function lineas_de(int $dato): array
{
  $idioma = idioma();
  $filas = consultar(
    "SELECT i.id, i.maquina_id, i.servicio_id, i.fecha_inicio, i.fecha_fin, i.origen, i.destino, i.detalle, i.importe_linea,
            s.tipo AS servicio_tipo, ta.clave AS tarifa_clave, a.estado AS alquiler,
            COALESCE(mt.nombre, mes.nombre, st.nombre, ses.nombre) AS nombre,
            (SELECT f.ruta FROM maquina_fotos f WHERE f.maquina_id = i.maquina_id ORDER BY f.orden LIMIT 1) AS foto
       FROM datos_items i
       LEFT JOIN maquina_textos mes ON mes.maquina_id = i.maquina_id AND mes.idioma = 'es'
       LEFT JOIN maquina_textos mt  ON mt.maquina_id = i.maquina_id AND mt.idioma = ?
       LEFT JOIN servicios s ON s.id = i.servicio_id
       LEFT JOIN servicio_textos ses ON ses.servicio_id = i.servicio_id AND ses.idioma = 'es'
       LEFT JOIN servicio_textos st  ON st.servicio_id = i.servicio_id AND st.idioma = ?
       LEFT JOIN servicio_tarifas ta ON ta.id = i.tarifa_id
       LEFT JOIN alquileres a ON a.item_id = i.id
      WHERE i.dato_id = ?
      ORDER BY i.id", [$idioma, $idioma, $dato]);
  $lineas = [];
  foreach ($filas as $f) {
    if ($f['maquina_id']) {
      $detalle = $f['fecha_inicio'] ? t('Alquiler') . ', ' . texto_dias($f['fecha_inicio'], $f['fecha_fin']) : t('Compra');
      $foto = $f['foto'] ?: 'img/taller.jpg';
    } else {
      $foto = 'img/' . FOTOS_SERVICIO[$f['servicio_tipo']];
      $detalle = match ($f['servicio_tipo']) {
        'elevacion_operador' => t($f['tarifa_clave'] === 'sin_operador' ? 'Sin operador' : 'Con operador') . ', ' . texto_dias($f['fecha_inicio'], $f['fecha_fin']),
        'transporte'         => t('De {origen} a {destino}, el {fecha}', ['origen' => $f['origen'], 'destino' => $f['destino'], 'fecha' => fecha($f['fecha_inicio'])]),
        default              => (string) $f['detalle'],
      };
    }
    if ($f['alquiler']) $detalle .= ', ' . t(ESTADOS_CLIENTE[$f['alquiler']][0]);
    $lineas[] = ['nombre' => $f['nombre'], 'foto' => $foto, 'detalle' => $detalle,
                 'importe' => $f['importe_linea'] === null ? null : (float) $f['importe_linea']];
  }
  return $lineas;
}

/* Resumen de los artículos para los listados: «Plataforma y Elevación con operador» */
function resumen_articulos(array $lineas): string
{
  $nombres = array_column($lineas, 'nombre');
  if (count($nombres) <= 2) return implode(' ' . t('y') . ' ', $nombres);
  return $nombres[0] . ' ' . t('y {n} más', ['n' => count($nombres) - 1]);
}

/* ---------- Presupuestos ---------- */

function presupuestos_cliente(int $cliente): array
{
  $filas = consultar(
    "SELECT d.id, d.estado, d.importe, d.creado_en, p.validez_hasta
       FROM datos d JOIN presupuestos p ON p.id = d.id
      WHERE d.tipo = 'presupuesto' AND d.cliente_id = ?
      ORDER BY d.creado_en DESC, d.id DESC", [$cliente]);
  foreach ($filas as &$f) $f['lineas'] = lineas_de((int) $f['id']);
  return $filas;
}

/* Un presupuesto del cliente, con sus artículos e historial; null si no es suyo */
function presupuesto_cliente(int $cliente, int $id): ?array
{
  $p = consultar_una(
    "SELECT d.id, d.estado, d.importe, d.creado_en, d.nombre_contacto, d.empresa, d.telefono, d.email, d.municipio_obra,
            p.mensaje, p.respuesta, p.validez_hasta,
            (SELECT pe.id FROM pedidos pe WHERE pe.presupuesto_id = d.id) AS pedido_id
       FROM datos d JOIN presupuestos p ON p.id = d.id
      WHERE d.id = ? AND d.tipo = 'presupuesto' AND d.cliente_id = ?", [$id, $cliente]);
  if (!$p) return null;
  $p['lineas'] = lineas_de($id);
  $p['mensajes'] = consultar('SELECT autor, texto, importe_propuesto, creado_en FROM presupuesto_mensajes WHERE presupuesto_id = ? ORDER BY creado_en, id', [$id]);
  $p['vigente'] = $p['validez_hasta'] === null || $p['validez_hasta'] >= date('Y-m-d');
  return $p;
}

/* El cliente acepta: solo si está pendiente de él y sigue vigente.
   Devuelve '' si se ha aceptado o el motivo por el que no. */
function aceptar_presupuesto(array $p): string
{
  if ($p['estado'] !== 'pendiente_cliente') return 'Este presupuesto no está pendiente de su respuesta.';
  if (!$p['vigente']) return 'Este presupuesto ha caducado. Pida otro y se lo enviaremos actualizado.';
  ejecutar("UPDATE datos SET estado = 'aceptado' WHERE id = ? AND estado = 'pendiente_cliente'", [$p['id']]);
  return '';
}

/* Pide otro: queda un mensaje del cliente y vuelve a «Pendiente de Hermagas» */
function pedir_otro_presupuesto(array $p, string $mensaje, string $importe): void
{
  en_transaccion(function () use ($p, $mensaje, $importe) {
    ejecutar("INSERT INTO presupuesto_mensajes (presupuesto_id, autor, texto, importe_propuesto) VALUES (?, 'cliente', ?, ?)",
             [$p['id'], $mensaje, $importe === '' ? null : $importe]);
    ejecutar("UPDATE datos SET estado = 'pendiente_hermagas' WHERE id = ?", [$p['id']]);
  });
}

function rechazar_presupuesto(array $p): void
{
  ejecutar("UPDATE datos SET estado = 'cerrado_sin_acuerdo' WHERE id = ? AND estado IN ('pendiente_cliente', 'pendiente_hermagas')", [$p['id']]);
}

/* ---------- Pedidos ---------- */

function pedidos_cliente(int $cliente): array
{
  $filas = consultar(
    "SELECT d.id, d.estado, d.importe, d.creado_en, pe.origen, pe.presupuesto_id
       FROM datos d JOIN pedidos pe ON pe.id = d.id
      WHERE d.tipo = 'pedido' AND d.cliente_id = ?
      ORDER BY d.creado_en DESC, d.id DESC", [$cliente]);
  foreach ($filas as &$f) $f['lineas'] = lineas_de((int) $f['id']);
  return $filas;
}

function pedido_cliente(int $cliente, int $id): ?array
{
  $p = consultar_una(
    "SELECT d.id, d.estado, d.importe, d.creado_en, d.empresa, d.nombre_contacto, d.entrega, d.entrega_direccion,
            d.entrega_cp, d.entrega_municipio, pe.origen, pe.presupuesto_id, pe.nif_cif, pe.direccion_facturacion, pe.fecha_pago
       FROM datos d JOIN pedidos pe ON pe.id = d.id
      WHERE d.id = ? AND d.tipo = 'pedido' AND d.cliente_id = ?", [$id, $cliente]);
  if (!$p) return null;
  $p['lineas'] = lineas_de($id);
  return $p;
}

function origen_pedido(array $p): string
{
  return $p['origen'] === 'compra' ? t('Compra online') : t('Presupuesto {n}', ['n' => numero($p['presupuesto_id'])]);
}

/* ---------- Números del inicio del área ---------- */

function contadores_cliente(int $cliente): array
{
  return array_map('intval', consultar_una(
    "SELECT
       (SELECT COUNT(*) FROM datos WHERE tipo = 'presupuesto' AND cliente_id = ? AND estado = 'pendiente_cliente') AS por_responder,
       (SELECT COUNT(*) FROM datos WHERE tipo = 'presupuesto' AND cliente_id = ? AND YEAR(creado_en) = YEAR(CURDATE())) AS presupuestos_anio,
       (SELECT COUNT(*) FROM datos WHERE tipo = 'pedido' AND cliente_id = ? AND estado IN ('pagado', 'en_preparacion')) AS pedidos_en_curso,
       (SELECT COUNT(*) FROM alquileres a JOIN datos d ON d.id = a.pedido_id WHERE d.cliente_id = ? AND a.estado = 'en_curso') AS alquileres_en_curso",
    [$cliente, $cliente, $cliente, $cliente]));
}
