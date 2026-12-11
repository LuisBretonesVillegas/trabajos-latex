<?php
/* =====================================================================
   Hermagas SL : Capa de lógica del panel del Administrador (SP7)
   Todo lo que el panel lee o escribe en la base de datos pasa por aquí:
     - panel_registros('clientes')      lista de clientes (para listados)
     - panel_registro('clientes', 3)    un cliente (para su formulario)
     - guardar_cliente(), borrar_cliente()...  alta, cambios y borrado
   Las páginas de admin/ solo validan el formulario, llaman a estas
   funciones y enseñan el resultado. Así la lógica no se repite en cada
   página y es fácil de revisar.

   Los textos que dependen del idioma (nombre de una máquina...) se leen y
   se guardan en español: el panel está en español. Si un texto no tiene
   traducción al inglés, la web pública enseña el español (php/catalogo.php).

   Lo carga cada página del panel que lo necesita:
       require RAIZ . '/php/panel.php';
   ===================================================================== */

/* ---------- Textos de los estados (etiqueta de color de los listados) ---------- */

const ESTADOS_PANEL = [
  /* presupuestos */
  'pendiente_hermagas'  => ['Pendiente de Hermagas', 'ambar'],
  'pendiente_cliente'   => ['Pendiente del cliente', 'azul'],
  'aceptado'            => ['Aceptado', 'verde'],
  'cerrado_sin_acuerdo' => ['Cerrado sin acuerdo', 'gris'],
  /* pedidos */
  'pagado'              => ['Pagado', 'azul'],
  'en_preparacion'      => ['En preparación', 'ambar'],
  'entregado'           => ['Entregado', 'verde'],
  /* alquileres */
  'reservado'           => ['Reservado', 'azul'],
  'en_curso'            => ['En curso', 'ambar'],
  'finalizado'          => ['Finalizado', 'gris'],
  /* publicación */
  'publicada'           => ['Publicada', 'verde'],
  'borrador'            => ['Borrador', 'gris'],
  'oculta'              => ['Oculta', 'gris'],
  'vendida_alquilada'   => ['Vendida o alquilada', 'gris'],
];

const TIPOS_MAQUINA = [
  'plataforma_elevadora'    => 'Plataforma elevadora',
  'manipulador_telescopico' => 'Manipulador telescópico',
  'grua'                    => 'Grúa',
  'vehiculo_transporte'     => 'Vehículo de transporte',
];

const MODALIDADES = ['venta' => 'Venta', 'alquiler' => 'Alquiler', 'ambas' => 'Venta y alquiler'];

/* <span class="etiqueta etiqueta--verde">Publicada</span> */
function etiqueta_estado(string $estado): string
{
  [$texto, $color] = ESTADOS_PANEL[$estado] ?? [$estado, 'gris'];
  return '<span class="etiqueta etiqueta--' . $color . '">' . e($texto) . '</span>';
}

/* Importe para un campo de formulario: 114.95 -> «114,95»; null -> «» */
function importe_campo($valor): string
{
  return $valor === null || $valor === '' ? '' : number_format((float) $valor, 2, ',', '');
}

/* null si el campo se dejó vacío; si no, el número (ya validado) */
function numero_o_null(string $valor): ?string
{
  return $valor === '' ? null : $valor;
}

/* ¿El error de la base de datos es porque otra tabla usa este registro?
   (clave ajena: p. ej. borrar una máquina que está en un pedido) */
function es_error_en_uso(Throwable $error): bool
{
  return $error instanceof PDOException && ($error->errorInfo[1] ?? 0) === 1451;
}

/* =====================================================================
   1. LECTURA: listados y registros
   ===================================================================== */

/* Todos los registros de una colección, con los nombres de campo que usan
   los formularios del panel (name="..." y data-dato="...") */
function panel_registros(string $coleccion): array
{
  return match ($coleccion) {
    'maquinas'     => panel_maquinas(),
    'servicios'    => panel_servicios(),
    'trabajos'     => panel_trabajos(),
    'clientes'     => panel_clientes(),
    'presupuestos' => panel_presupuestos(),
    'pedidos'      => panel_pedidos(),
    'alquileres'   => panel_alquileres(),
    default        => throw new InvalidArgumentException("Colección desconocida: $coleccion"),
  };
}

/* Un registro, o null si no existe */
function panel_registro(string $coleccion, int $id): ?array
{
  foreach (panel_registros($coleccion) as $registro) {
    if ((int) $registro['id'] === $id) return $registro;
  }
  return null;
}

function panel_maquinas(): array
{
  $filas = consultar(
    "SELECT m.id, t.nombre, t.descripcion, mm.tipo, mm.modalidad, mm.marca, mm.modelo,
            m.anio, m.estado, m.precio_venta, m.precio_alquiler_dia, m.precio_consultar,
            m.destacada, m.estado_publicacion
       FROM maquinas m
       JOIN maquina_modelos mm ON mm.id = m.modelo_id
       JOIN maquina_textos t ON t.maquina_id = m.id AND t.idioma = 'es'
      ORDER BY m.creado_en DESC, m.id DESC");
  $caracteristicas = consultar(
    "SELECT c.maquina_id, c.orden, t.dato, t.valor
       FROM maquina_caracteristicas c
       JOIN caracteristica_textos t ON t.caracteristica_id = c.id AND t.idioma = 'es'
      ORDER BY c.maquina_id, c.orden");
  $fotos = consultar('SELECT maquina_id, ruta FROM maquina_fotos ORDER BY maquina_id, orden');

  $porId = [];
  foreach ($filas as $f) {
    $f['id'] = (int) $f['id'];
    $f['precio_consultar'] = (bool) $f['precio_consultar'];
    $f['destacada'] = (bool) $f['destacada'];
    $f['precio_venta_num'] = $f['precio_venta'];
    $f['precio_alquiler_num'] = $f['precio_alquiler_dia'];
    $f['precio_venta'] = importe_campo($f['precio_venta']);
    $f['precio_alquiler_dia'] = importe_campo($f['precio_alquiler_dia']);
    $f['caracteristicas'] = [];
    $f['fotos'] = [];
    $porId[$f['id']] = $f;
  }
  foreach ($caracteristicas as $c) {
    if (isset($porId[(int) $c['maquina_id']])) $porId[(int) $c['maquina_id']]['caracteristicas'][] = [$c['dato'], $c['valor']];
  }
  foreach ($fotos as $foto) {
    if (isset($porId[(int) $foto['maquina_id']])) $porId[(int) $foto['maquina_id']]['fotos'][] = $foto['ruta'];
  }
  return array_values($porId);
}

function panel_servicios(): array
{
  $filas = consultar(
    "SELECT s.id, s.tipo, s.precio_consultar, s.estado_publicacion,
            t.nombre, t.titulo_seo, t.descripcion, t.puntos_incluye,
            ta.tarifa, ta.unidad AS unidad_tarifa
       FROM servicios s
       JOIN servicio_textos t ON t.servicio_id = s.id AND t.idioma = 'es'
       LEFT JOIN servicio_tarifas ta ON ta.servicio_id = s.id AND ta.principal = TRUE
      ORDER BY s.id");
  foreach ($filas as &$f) {
    $f['id'] = (int) $f['id'];
    $f['precio_consultar'] = (bool) $f['precio_consultar'];
    $f['tarifa_num'] = $f['tarifa'];
    $f['tarifa'] = importe_campo($f['tarifa']);
    $f['unidad_tarifa'] = $f['unidad_tarifa'] ?? '';
  }
  return $filas;
}

function panel_trabajos(): array
{
  $filas = consultar(
    "SELECT tr.id, t.titulo, t.descripcion, s.tipo AS servicio_id, st.nombre AS servicio,
            tr.municipio, tr.anio, tr.nombre_cliente, tr.autoriza_nombre, tr.visible_inicio
       FROM trabajos tr
       JOIN trabajo_textos t ON t.trabajo_id = tr.id AND t.idioma = 'es'
       JOIN servicios s ON s.id = tr.servicio_id
       JOIN servicio_textos st ON st.servicio_id = s.id AND st.idioma = 'es'
      ORDER BY tr.anio DESC, tr.id DESC");
  $fotos = consultar('SELECT trabajo_id, ruta FROM trabajo_fotos ORDER BY trabajo_id, orden');
  foreach ($filas as &$f) {
    $f['id'] = (int) $f['id'];
    $f['anio'] = $f['anio'] === null ? '' : (string) $f['anio'];
    $f['autoriza_nombre'] = (bool) $f['autoriza_nombre'];
    $f['visible_inicio'] = (bool) $f['visible_inicio'];
    $f['fotos'] = [];
    foreach ($fotos as $foto) {
      if ((int) $foto['trabajo_id'] === $f['id']) $f['fotos'][] = $foto['ruta'];
    }
  }
  return $filas;
}

function panel_clientes(): array
{
  $filas = consultar(
    "SELECT c.id, c.razon_social, c.cif, c.contacto, c.telefono, c.como_nos_conocio,
            u.login, u.activo, u.creado_en
       FROM clientes c JOIN usuarios u ON u.id = c.id
      ORDER BY u.creado_en DESC, c.id DESC");
  foreach ($filas as &$f) {
    $f['id'] = (int) $f['id'];
    $f['activo'] = (bool) $f['activo'];
    $f['como_nos_conocio'] = $f['como_nos_conocio'] ?? '';
    $f['alta'] = fecha($f['creado_en']);
  }
  return $filas;
}

/* Descripción corta de cada artículo de un presupuesto o pedido:
   «Plataforma de tijera 12 m (alquiler, 10/11/2026 a 14/11/2026)» */
function articulos_de(array $ids): array
{
  if (!$ids) return [];
  $huecos = implode(',', array_fill(0, count($ids), '?'));
  $filas = consultar(
    "SELECT i.id, i.dato_id, i.maquina_id, i.fecha_inicio, i.fecha_fin, i.origen, i.destino, i.importe_linea,
            COALESCE(mt.nombre, st.nombre) AS nombre
       FROM datos_items i
       LEFT JOIN maquina_textos mt  ON mt.maquina_id = i.maquina_id AND mt.idioma = 'es'
       LEFT JOIN servicio_textos st ON st.servicio_id = i.servicio_id AND st.idioma = 'es'
      WHERE i.dato_id IN ($huecos)
      ORDER BY i.dato_id, i.id", $ids);
  $porDato = [];
  foreach ($filas as $f) {
    $texto = $f['nombre'];
    if ($f['fecha_inicio']) $texto .= ' (' . fecha($f['fecha_inicio']) . ' a ' . fecha($f['fecha_fin']) . ')';
    elseif ($f['origen']) $texto .= ' (' . $f['origen'] . ' a ' . $f['destino'] . ')';
    elseif ($f['maquina_id']) $texto .= ' (compra)';
    $porDato[(int) $f['dato_id']][] = $texto;
  }
  return $porDato;
}

function panel_presupuestos(): array
{
  $filas = consultar(
    "SELECT d.id, d.estado, d.nombre_contacto AS contacto, d.empresa, d.telefono, d.email,
            d.municipio_obra, d.importe, d.creado_en, d.cliente_id,
            p.mensaje, p.respuesta, p.nota_interna, p.validez_hasta, p.condicion,
            (SELECT COUNT(*) FROM datos_items i WHERE i.dato_id = d.id) AS articulos,
            (SELECT pe.id FROM pedidos pe WHERE pe.presupuesto_id = d.id) AS pedido_id
       FROM datos d JOIN presupuestos p ON p.id = d.id
      WHERE d.tipo = 'presupuesto'
      ORDER BY d.creado_en DESC, d.id DESC");
  $articulos = articulos_de(array_column($filas, 'id'));
  foreach ($filas as &$f) {
    $f['id'] = (int) $f['id'];
    $f['numero'] = numero($f['id']);
    $f['fecha'] = fecha($f['creado_en']);
    $f['empresa'] = $f['empresa'] ?? '';
    $f['municipio_obra'] = $f['municipio_obra'] ?? '';
    $f['mensaje'] = $f['mensaje'] ?? '';
    $f['respuesta'] = $f['respuesta'] ?? '';
    $f['nota_interna'] = $f['nota_interna'] ?? '';
    $f['validez_hasta'] = $f['validez_hasta'] ?? '';
    $f['importe_num'] = $f['importe'];
    $f['importe'] = importe_campo($f['importe']);
    $f['articulos'] = (int) $f['articulos'];
    $f['lista_articulos'] = implode('; ', $articulos[$f['id']] ?? []);
    $f['estado_texto'] = ESTADOS_PANEL[$f['estado']][0];
  }
  return $filas;
}

function panel_pedidos(): array
{
  $filas = consultar(
    "SELECT d.id, d.estado, d.nombre_contacto AS contacto, d.empresa, d.telefono, d.email,
            d.importe, d.creado_en, d.entrega, d.entrega_direccion, d.entrega_cp, d.entrega_municipio,
            pe.origen, pe.presupuesto_id, pe.referencia_pago, pe.nif_cif, pe.direccion_facturacion
       FROM datos d JOIN pedidos pe ON pe.id = d.id
      WHERE d.tipo = 'pedido'
      ORDER BY d.creado_en DESC, d.id DESC");
  $articulos = articulos_de(array_column($filas, 'id'));
  foreach ($filas as &$f) {
    $f['id'] = (int) $f['id'];
    $f['numero'] = numero($f['id']);
    $f['fecha'] = fecha($f['creado_en']);
    $f['empresa'] = $f['empresa'] ?? '';
    $f['origen_texto'] = $f['origen'] === 'compra' ? 'Compra online' : 'Presupuesto ' . numero($f['presupuesto_id']);
    $f['importe_num'] = $f['importe'];
    $f['importe'] = euros($f['importe']);
    $f['articulos'] = implode('; ', $articulos[$f['id']] ?? []);
    $f['entrega_texto'] = $f['entrega'] === 'recogida_en_taller'
      ? 'Recogida en el taller'
      : 'Entrega en la obra: ' . trim("{$f['entrega_direccion']}, {$f['entrega_cp']} {$f['entrega_municipio']}", ', ');
    $f['estado_texto'] = ESTADOS_PANEL[$f['estado']][0];
  }
  return $filas;
}

function panel_alquileres(): array
{
  $filas = consultar(
    "SELECT a.id, a.estado, a.item_id, a.pedido_id, i.fecha_inicio, i.fecha_fin,
            d.municipio_obra, d.entrega_municipio, d.cliente_id,
            COALESCE(c.razon_social, d.empresa, d.nombre_contacto) AS cliente,
            mt.nombre AS maquina
       FROM alquileres a
       JOIN datos_items i ON i.id = a.item_id
       JOIN datos d ON d.id = a.pedido_id
       LEFT JOIN clientes c ON c.id = d.cliente_id
       LEFT JOIN maquina_textos mt ON mt.maquina_id = i.maquina_id AND mt.idioma = 'es'
      ORDER BY i.fecha_inicio DESC, a.id DESC");
  foreach ($filas as &$f) {
    $f['id'] = (int) $f['id'];
    $f['numero'] = 'A-' . str_pad((string) $f['id'], 3, '0', STR_PAD_LEFT);
    $f['pedido'] = numero($f['pedido_id']);
    $f['municipio_obra'] = $f['municipio_obra'] ?? $f['entrega_municipio'] ?? '';
    $f['periodo'] = fecha($f['fecha_inicio']) . ' a ' . fecha($f['fecha_fin']);
    $f['estado_texto'] = ESTADOS_PANEL[$f['estado']][0];
  }
  return $filas;
}

/* Artículos de alquiler de pedidos pagados que aún no tienen su alquiler
   registrado: son los que se pueden elegir en «Nuevo alquiler» */
function alquileres_por_registrar(): array
{
  return consultar(
    "SELECT i.id, d.id AS pedido_id, i.fecha_inicio, i.fecha_fin, mt.nombre AS maquina,
            COALESCE(c.razon_social, d.empresa, d.nombre_contacto) AS cliente
       FROM datos_items i
       JOIN datos d ON d.id = i.dato_id AND d.tipo = 'pedido'
       JOIN maquina_textos mt ON mt.maquina_id = i.maquina_id AND mt.idioma = 'es'
       LEFT JOIN clientes c ON c.id = d.cliente_id
      WHERE i.fecha_inicio IS NOT NULL
        AND NOT EXISTS (SELECT 1 FROM alquileres a WHERE a.item_id = i.id)
      ORDER BY d.id DESC, i.id");
}

/* Números del panel de inicio y del menú lateral */
function panel_contadores(): array
{
  $fila = consultar_una(
    "SELECT
       (SELECT COUNT(*) FROM datos WHERE tipo = 'presupuesto' AND estado = 'pendiente_hermagas') AS presupuestos_pendientes,
       (SELECT COUNT(*) FROM datos WHERE tipo = 'presupuesto'
          AND creado_en >= DATE_FORMAT(CURDATE(), '%Y-%m-01')) AS presupuestos_mes,
       (SELECT COUNT(*) FROM datos WHERE tipo = 'pedido' AND estado = 'pagado') AS pedidos_por_preparar,
       (SELECT COUNT(*) FROM maquinas WHERE estado_publicacion = 'publicada') AS maquinas_publicadas");
  return array_map('intval', $fila);
}

/* =====================================================================
   2. FOTOS SUBIDAS
   Se guardan en img/subidas/ con un nombre al azar (nunca el que trae el
   fichero, que podría ser «../../php/config.php» o «foto.php»). Se mira
   el CONTENIDO del fichero con getimagesize(): si no es de verdad una
   imagen JPG o PNG, no se guarda, aunque se llame .jpg.
   ===================================================================== */

const FOTO_MAXIMO_BYTES = 5 * 1024 * 1024;
const CARPETA_SUBIDAS = 'img/subidas';

/* Comprueba las fotos de un campo <input type="file" multiple>.
   Devuelve [lista de ficheros válidos, mensaje de error o ''] */
function fotos_recibidas(string $campo, int $maximo): array
{
  $f = $_FILES[$campo] ?? null;
  if (!$f || !is_array($f['name'])) return [[], ''];
  $validas = [];
  foreach ($f['name'] as $n => $nombre) {
    if ($f['error'][$n] === UPLOAD_ERR_NO_FILE) continue;
    if ($f['error'][$n] !== UPLOAD_ERR_OK) return [[], 'No se ha podido recibir una de las fotos. Pruebe con una más pequeña.'];
    if ($f['size'][$n] > FOTO_MAXIMO_BYTES) return [[], 'Cada foto puede pesar 5 MB como mucho.'];
    $info = @getimagesize($f['tmp_name'][$n]);
    $tipo = $info['mime'] ?? '';
    if (!in_array($tipo, ['image/jpeg', 'image/png'], true)) return [[], 'Las fotos tienen que ser JPG o PNG.'];
    $validas[] = ['temporal' => $f['tmp_name'][$n], 'extension' => $tipo === 'image/png' ? 'png' : 'jpg'];
  }
  if (count($validas) > $maximo) return [[], "Puede subir $maximo fotos como mucho."];
  return [$validas, ''];
}

/* Mueve las fotos ya comprobadas a img/subidas/ y devuelve sus rutas
   («img/subidas/3f9a...c1.jpg»), que es lo que se guarda en la base de datos */
function guardar_fotos(array $fotos): array
{
  $carpeta = RAIZ . '/' . CARPETA_SUBIDAS;
  if (!is_dir($carpeta)) mkdir($carpeta, 0755, true);
  $rutas = [];
  foreach ($fotos as $foto) {
    $nombre = bin2hex(random_bytes(12)) . '.' . $foto['extension'];
    if (move_uploaded_file($foto['temporal'], "$carpeta/$nombre")) $rutas[] = CARPETA_SUBIDAS . "/$nombre";
  }
  return $rutas;
}

/* Borra del disco las fotos subidas (las de img/ que venían con la web no se tocan) */
function borrar_ficheros_fotos(array $rutas): void
{
  foreach ($rutas as $ruta) {
    if (str_starts_with($ruta, CARPETA_SUBIDAS . '/') && is_file(RAIZ . '/' . $ruta)) unlink(RAIZ . '/' . $ruta);
  }
}

/* =====================================================================
   3. ESCRITURA: alta, modificación y borrado
   Cada guardar_...() recibe los datos YA validados por la página y
   devuelve el id del registro. Las que tocan varias tablas lo hacen en
   una transacción: o se guarda todo, o nada.
   ===================================================================== */

/* ---------- Máquinas ---------- */

/* El modelo (marca + modelo) es una tabla aparte porque varias máquinas
   pueden ser del mismo modelo. Se busca y, si no existe, se crea. */
function id_modelo(array $d): int
{
  $marca = $d['marca'];
  $modelo = $d['modelo'] !== '' ? $d['modelo'] : $d['nombre'];   // sin modelo: el nombre, para no mezclar máquinas distintas
  $fila = consultar_una('SELECT id FROM maquina_modelos WHERE marca = ? AND modelo = ?', [$marca, $modelo]);
  if ($fila) {
    ejecutar('UPDATE maquina_modelos SET tipo = ?, modalidad = ? WHERE id = ?', [$d['tipo'], $d['modalidad'], $fila['id']]);
    return (int) $fila['id'];
  }
  ejecutar('INSERT INTO maquina_modelos (marca, modelo, tipo, modalidad) VALUES (?, ?, ?, ?)', [$marca, $modelo, $d['tipo'], $d['modalidad']]);
  return (int) bd()->lastInsertId();
}

function guardar_maquina(?int $id, array $d, array $caracteristicas, array $fotosNuevas, bool $quitarFotos): int
{
  return en_transaccion(function () use ($id, $d, $caracteristicas, $fotosNuevas, $quitarFotos) {
    $modelo = id_modelo($d);
    $valores = [$modelo, (int) $d['anio'], $d['estado'], numero_o_null($d['precio_venta']), numero_o_null($d['precio_alquiler_dia']),
                $d['precio_consultar'] ? 1 : 0, $d['destacada'] ? 1 : 0, $d['estado_publicacion']];
    if ($id === null) {
      ejecutar('INSERT INTO maquinas (modelo_id, anio, estado, precio_venta, precio_alquiler_dia, precio_consultar, destacada, estado_publicacion)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)', $valores);
      $id = (int) bd()->lastInsertId();
      ejecutar("INSERT INTO maquina_textos (maquina_id, idioma, nombre, descripcion) VALUES (?, 'es', ?, ?)",
               [$id, $d['nombre'], $d['descripcion'] ?: null]);
    } else {
      ejecutar('UPDATE maquinas SET modelo_id = ?, anio = ?, estado = ?, precio_venta = ?, precio_alquiler_dia = ?,
                       precio_consultar = ?, destacada = ?, estado_publicacion = ? WHERE id = ?', array_merge($valores, [$id]));
      ejecutar("UPDATE maquina_textos SET nombre = ?, descripcion = ? WHERE maquina_id = ? AND idioma = 'es'",
               [$d['nombre'], $d['descripcion'] ?: null, $id]);
    }

    /* Características: la n.º 1 a 5 del formulario es la de orden 1 a 5.
       Se cambia el texto en español de la que ya existe (así no se pierde
       su traducción), se crea si es nueva y se borra si se ha vaciado. */
    foreach ($caracteristicas as $orden => [$dato, $valor]) {
      $existente = consultar_una('SELECT id FROM maquina_caracteristicas WHERE maquina_id = ? AND orden = ?', [$id, $orden]);
      if ($dato === '' || $valor === '') {
        if ($existente) ejecutar('DELETE FROM maquina_caracteristicas WHERE id = ?', [$existente['id']]);
      } elseif ($existente) {
        ejecutar("UPDATE caracteristica_textos SET dato = ?, valor = ? WHERE caracteristica_id = ? AND idioma = 'es'", [$dato, $valor, $existente['id']]);
      } else {
        ejecutar('INSERT INTO maquina_caracteristicas (maquina_id, orden) VALUES (?, ?)', [$id, $orden]);
        ejecutar("INSERT INTO caracteristica_textos (caracteristica_id, idioma, dato, valor) VALUES (?, 'es', ?, ?)",
                 [bd()->lastInsertId(), $dato, $valor]);
      }
    }

    /* Fotos: las nuevas van detrás de las que ya tenía (la primera es la principal) */
    if ($quitarFotos) {
      borrar_ficheros_fotos(array_column(consultar('SELECT ruta FROM maquina_fotos WHERE maquina_id = ?', [$id]), 'ruta'));
      ejecutar('DELETE FROM maquina_fotos WHERE maquina_id = ?', [$id]);
    }
    $orden = (int) consultar_una('SELECT COALESCE(MAX(orden), 0) AS n FROM maquina_fotos WHERE maquina_id = ?', [$id])['n'];
    foreach (guardar_fotos($fotosNuevas) as $ruta) {
      ejecutar('INSERT INTO maquina_fotos (maquina_id, ruta, orden) VALUES (?, ?, ?)', [$id, $ruta, ++$orden]);
    }
    return $id;
  });
}

/* Devuelve '' si se ha borrado, o el motivo por el que no se puede */
function borrar_maquina(int $id): string
{
  $fotos = array_column(consultar('SELECT ruta FROM maquina_fotos WHERE maquina_id = ?', [$id]), 'ruta');
  try {
    ejecutar('DELETE FROM maquinas WHERE id = ?', [$id]);   // textos, características y fotos se borran solos (ON DELETE CASCADE)
  } catch (PDOException $error) {
    if (!es_error_en_uso($error)) throw $error;
    return 'Esta máquina aparece en presupuestos o pedidos y no se puede borrar: el historial de ventas tiene que conservarse. Márquela como «Oculta» o «Vendida o alquilada» y dejará de verse en la web.';
  }
  borrar_ficheros_fotos($fotos);
  return '';
}

/* ---------- Servicios ---------- */

function guardar_servicio(?int $id, array $d): int
{
  return en_transaccion(function () use ($id, $d) {
    if ($id === null) {
      ejecutar('INSERT INTO servicios (tipo, precio_consultar, estado_publicacion) VALUES (?, ?, ?)',
               [$d['tipo'], $d['precio_consultar'] ? 1 : 0, $d['estado_publicacion']]);
      $id = (int) bd()->lastInsertId();
      ejecutar("INSERT INTO servicio_textos (servicio_id, idioma, nombre, titulo_seo, descripcion, puntos_incluye) VALUES (?, 'es', ?, ?, ?, ?)",
               [$id, $d['nombre'], $d['titulo_seo'] ?: null, $d['descripcion'], $d['puntos_incluye'] ?: null]);
    } else {
      ejecutar('UPDATE servicios SET tipo = ?, precio_consultar = ?, estado_publicacion = ? WHERE id = ?',
               [$d['tipo'], $d['precio_consultar'] ? 1 : 0, $d['estado_publicacion'], $id]);
      ejecutar("UPDATE servicio_textos SET nombre = ?, titulo_seo = ?, descripcion = ?, puntos_incluye = ? WHERE servicio_id = ? AND idioma = 'es'",
               [$d['nombre'], $d['titulo_seo'] ?: null, $d['descripcion'], $d['puntos_incluye'] ?: null, $id]);
    }
    /* Tarifa principal (la que sale en la tarjeta del servicio). Las demás
       tarifas (sin operador, mínimo por trayecto...) no se tocan aquí. */
    if ($d['tarifa'] !== '') {
      $principal = consultar_una('SELECT id FROM servicio_tarifas WHERE servicio_id = ? AND principal = TRUE', [$id]);
      if ($principal) {
        ejecutar('UPDATE servicio_tarifas SET tarifa = ?, unidad = ? WHERE id = ?', [$d['tarifa'], $d['unidad_tarifa'], $principal['id']]);
      } else {
        ejecutar("INSERT INTO servicio_tarifas (servicio_id, clave, tarifa, unidad, principal) VALUES (?, 'general', ?, ?, TRUE)",
                 [$id, $d['tarifa'], $d['unidad_tarifa']]);
      }
    }
    return $id;
  });
}

function borrar_servicio(int $id): string
{
  try {
    ejecutar('DELETE FROM servicios WHERE id = ?', [$id]);
  } catch (PDOException $error) {
    if (!es_error_en_uso($error)) throw $error;
    return 'Este servicio tiene trabajos destacados, presupuestos o pedidos y no se puede borrar. Márquelo como «Oculta» y dejará de verse en la web.';
  }
  return '';
}

/* ---------- Trabajos destacados ---------- */

function guardar_trabajo(?int $id, array $d, array $fotosNuevas, bool $quitarFotos): int
{
  return en_transaccion(function () use ($id, $d, $fotosNuevas, $quitarFotos) {
    $servicio = (int) consultar_una('SELECT id FROM servicios WHERE tipo = ?', [$d['servicio_id']])['id'];
    $valores = [$servicio, $d['municipio'] ?: null, $d['anio'] === '' ? null : (int) $d['anio'], $d['nombre_cliente'] ?: null,
                $d['autoriza_nombre'] ? 1 : 0, $d['visible_inicio'] ? 1 : 0];
    if ($id === null) {
      ejecutar('INSERT INTO trabajos (servicio_id, municipio, anio, nombre_cliente, autoriza_nombre, visible_inicio) VALUES (?, ?, ?, ?, ?, ?)', $valores);
      $id = (int) bd()->lastInsertId();
      ejecutar("INSERT INTO trabajo_textos (trabajo_id, idioma, titulo, descripcion) VALUES (?, 'es', ?, ?)", [$id, $d['titulo'], $d['descripcion'] ?: null]);
    } else {
      ejecutar('UPDATE trabajos SET servicio_id = ?, municipio = ?, anio = ?, nombre_cliente = ?, autoriza_nombre = ?, visible_inicio = ? WHERE id = ?',
               array_merge($valores, [$id]));
      ejecutar("UPDATE trabajo_textos SET titulo = ?, descripcion = ? WHERE trabajo_id = ? AND idioma = 'es'", [$d['titulo'], $d['descripcion'] ?: null, $id]);
    }
    if ($quitarFotos) {
      borrar_ficheros_fotos(array_column(consultar('SELECT ruta FROM trabajo_fotos WHERE trabajo_id = ?', [$id]), 'ruta'));
      ejecutar('DELETE FROM trabajo_fotos WHERE trabajo_id = ?', [$id]);
    }
    $orden = (int) consultar_una('SELECT COALESCE(MAX(orden), 0) AS n FROM trabajo_fotos WHERE trabajo_id = ?', [$id])['n'];
    foreach (guardar_fotos($fotosNuevas) as $ruta) {
      ejecutar('INSERT INTO trabajo_fotos (trabajo_id, ruta, orden) VALUES (?, ?, ?)', [$id, $ruta, ++$orden]);
    }
    return $id;
  });
}

function borrar_trabajo(int $id): string
{
  $fotos = array_column(consultar('SELECT ruta FROM trabajo_fotos WHERE trabajo_id = ?', [$id]), 'ruta');
  ejecutar('DELETE FROM trabajos WHERE id = ?', [$id]);
  borrar_ficheros_fotos($fotos);
  return '';
}

/* ---------- Clientes ---------- */

/* ¿Hay otra cuenta con ese correo? ($id: la cuenta que se está editando) */
function login_ocupado(string $login, ?int $id): bool
{
  return consultar_una('SELECT id FROM usuarios WHERE login = ? AND id <> ?', [$login, $id ?? 0]) !== null;
}

function guardar_cliente(?int $id, array $d): int
{
  return en_transaccion(function () use ($id, $d) {
    $conocio = $d['como_nos_conocio'] ?: null;
    if ($id === null) {
      ejecutar("INSERT INTO usuarios (login, password_hash, rol, activo) VALUES (?, ?, 'cliente', ?)",
               [$d['login'], password_hash($d['password'], PASSWORD_DEFAULT), $d['activo'] ? 1 : 0]);
      $id = (int) bd()->lastInsertId();
      ejecutar('INSERT INTO clientes (id, razon_social, cif, contacto, telefono, como_nos_conocio) VALUES (?, ?, ?, ?, ?, ?)',
               [$id, $d['razon_social'], $d['cif'], $d['contacto'], $d['telefono'], $conocio]);
    } else {
      ejecutar("UPDATE usuarios SET login = ?, activo = ? WHERE id = ? AND rol = 'cliente'", [$d['login'], $d['activo'] ? 1 : 0, $id]);
      ejecutar('UPDATE clientes SET razon_social = ?, cif = ?, contacto = ?, telefono = ?, como_nos_conocio = ? WHERE id = ?',
               [$d['razon_social'], $d['cif'], $d['contacto'], $d['telefono'], $conocio, $id]);
    }
    return $id;
  });
}

function borrar_cliente(int $id): string
{
  try {
    ejecutar("DELETE FROM usuarios WHERE id = ? AND rol = 'cliente'", [$id]);   // su fila de clientes se borra sola
  } catch (PDOException $error) {
    if (!es_error_en_uso($error)) throw $error;
    return 'Este cliente tiene presupuestos o pedidos y no se puede borrar: hay que conservar el historial. Desactive su cuenta y ya no podrá entrar.';
  }
  return '';
}

/* ---------- Presupuestos ---------- */

/* Hermagas responde: importe, validez y mensaje. Pasa a «Pendiente del
   cliente», que lo verá en «Mis presupuestos» y podrá aceptarlo y pagarlo. */
function responder_presupuesto(int $id, array $d): void
{
  en_transaccion(function () use ($id, $d) {
    ejecutar("UPDATE datos SET importe = ?, estado = 'pendiente_cliente' WHERE id = ? AND tipo = 'presupuesto'", [$d['importe'], $id]);
    ejecutar('UPDATE presupuestos SET respuesta = ?, validez_hasta = ?, condicion = ?, nota_interna = ? WHERE id = ?',
             [$d['respuesta'], $d['validez_hasta'], $d['condicion'], $d['nota_interna'] ?: null, $id]);
    ejecutar("INSERT INTO presupuesto_mensajes (presupuesto_id, autor, texto, importe_propuesto) VALUES (?, 'hermagas', ?, ?)",
             [$id, $d['respuesta'], $d['importe']]);
  });
}

function cerrar_presupuesto(int $id): void
{
  ejecutar("UPDATE datos SET estado = 'cerrado_sin_acuerdo' WHERE id = ? AND tipo = 'presupuesto' AND estado <> 'aceptado'", [$id]);
}

function borrar_presupuesto(int $id): string
{
  try {
    ejecutar("DELETE FROM datos WHERE id = ? AND tipo = 'presupuesto'", [$id]);   // artículos, mensajes y presupuesto, en cascada
  } catch (PDOException $error) {
    if (!es_error_en_uso($error)) throw $error;
    return 'Este presupuesto ya se ha pagado y tiene un pedido: no se puede borrar.';
  }
  return '';
}

/* ---------- Pedidos ---------- */
/* Un pedido es una venta cobrada: no se borra (contabilidad y facturas).
   Solo cambia de estado: pagado, en preparación, entregado. */

function cambiar_estado_pedido(int $id, string $estado): void
{
  ejecutar("UPDATE datos SET estado = ? WHERE id = ? AND tipo = 'pedido'", [$estado, $id]);
}

/* ---------- Alquileres ---------- */

function guardar_alquiler(?int $id, array $d): int
{
  return en_transaccion(function () use ($id, $d) {
    if ($id === null) {
      $item = consultar_una('SELECT dato_id FROM datos_items WHERE id = ?', [$d['item_id']]);
      ejecutar('INSERT INTO alquileres (pedido_id, item_id, estado) VALUES (?, ?, ?)', [$item['dato_id'], $d['item_id'], $d['estado']]);
      return (int) bd()->lastInsertId();
    }
    ejecutar('UPDATE alquileres SET estado = ? WHERE id = ?', [$d['estado'], $id]);
    /* Las fechas son las del artículo del pedido: si se cambian (el cliente
       alarga la obra), se cambian allí, para que todo cuadre */
    ejecutar('UPDATE datos_items i JOIN alquileres a ON a.item_id = i.id SET i.fecha_inicio = ?, i.fecha_fin = ? WHERE a.id = ?',
             [$d['fecha_inicio'], $d['fecha_fin'], $id]);
    return $id;
  });
}

function borrar_alquiler(int $id): string
{
  ejecutar('DELETE FROM alquileres WHERE id = ?', [$id]);
  return '';
}
