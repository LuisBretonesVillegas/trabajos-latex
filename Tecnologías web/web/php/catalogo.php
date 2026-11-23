<?php
/* =====================================================================
   Hermagas SL · Catálogo: máquinas, servicios y trabajos
   Consultas de la parte pública. Todas reciben el idioma: los textos
   (nombre, descripción...) salen de las tablas «..._textos» en ese idioma
   y, si falta la traducción, en español. Por eso se une dos veces cada
   tabla de textos: «t» en el idioma pedido y «es» en español, y se usa
   COALESCE(t.nombre, es.nombre): el primero que no esté vacío.
   ===================================================================== */

/* «Plataforma de tijera 12 m» -> «plataforma-de-tijera-12-m».
   Igual que slug() de js/sitio.js. */
function slug(string $texto): string
{
  $texto = mb_strtolower(trim($texto));
  $texto = strtr($texto, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
                          'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u', 'ç' => 'c']);
  return trim(preg_replace('/[^a-z0-9]+/', '-', $texto), '-');
}

/* Dirección de la ficha: el nombre y el número de la máquina, porque dos
   máquinas pueden llamarse igual (una en venta y otra en alquiler) */
function direccion_maquina(array $maquina): string
{
  return slug($maquina['nombre']) . '-' . $maquina['id'];
}

/* Máquinas con el formato que usan sitio.js, catalogo.js y ficha.js (el
   mismo que tenía la lista de ejemplo de datos.js).
   $todas = true: también borradores y ocultas (solo para el panel). */
function maquinas(string $idioma, bool $todas = false): array
{
  $filas = consultar(
    "SELECT m.id, mm.tipo, mm.modalidad, mm.marca, mm.modelo,
            COALESCE(t.nombre, es.nombre) AS nombre,
            COALESCE(t.descripcion, es.descripcion) AS descripcion,
            m.anio, m.estado, m.precio_venta, m.precio_alquiler_dia, m.precio_consultar,
            m.destacada, m.estado_publicacion, DATE(m.creado_en) AS creado_en
       FROM maquinas m
       JOIN maquina_modelos mm ON mm.id = m.modelo_id
       JOIN maquina_textos es  ON es.maquina_id = m.id AND es.idioma = 'es'
       LEFT JOIN maquina_textos t ON t.maquina_id = m.id AND t.idioma = ?
      " . ($todas ? '' : "WHERE m.estado_publicacion = 'publicada'") . "
      ORDER BY m.creado_en DESC",
    [$idioma]
  );
  if (!$filas) return [];

  /* Características y fotos de todas las máquinas en dos consultas (y no
     dos por máquina), y se reparten después */
  $ids = array_column($filas, 'id');
  $huecos = implode(',', array_fill(0, count($ids), '?'));   // ?,?,?... uno por máquina
  $caracteristicas = consultar(
    "SELECT c.maquina_id, COALESCE(t.dato, es.dato) AS dato, COALESCE(t.valor, es.valor) AS valor
       FROM maquina_caracteristicas c
       JOIN caracteristica_textos es ON es.caracteristica_id = c.id AND es.idioma = 'es'
       LEFT JOIN caracteristica_textos t ON t.caracteristica_id = c.id AND t.idioma = ?
      WHERE c.maquina_id IN ($huecos)
      ORDER BY c.maquina_id, c.orden",
    array_merge([$idioma], $ids)
  );
  $fotos = consultar("SELECT maquina_id, ruta FROM maquina_fotos WHERE maquina_id IN ($huecos) ORDER BY maquina_id, orden", $ids);

  $porId = [];
  foreach ($filas as $fila) {
    $fila['id'] = (int) $fila['id'];
    $fila['anio'] = (int) $fila['anio'];
    $fila['precio_venta'] = $fila['precio_venta'] === null ? null : (float) $fila['precio_venta'];
    $fila['precio_alquiler_dia'] = $fila['precio_alquiler_dia'] === null ? null : (float) $fila['precio_alquiler_dia'];
    $fila['precio_consultar'] = (bool) $fila['precio_consultar'];
    $fila['destacada'] = (bool) $fila['destacada'];
    $fila['direccion'] = direccion_maquina($fila);
    $fila['caracteristicas'] = [];
    $fila['fotos'] = [];
    $porId[$fila['id']] = $fila;
  }
  foreach ($caracteristicas as $c) $porId[(int) $c['maquina_id']]['caracteristicas'][] = [$c['dato'], $c['valor']];
  /* Las rutas se guardan desde web/ («img/grua.jpg»); el JavaScript ya añade «img/» */
  foreach ($fotos as $f) $porId[(int) $f['maquina_id']]['fotos'][] = preg_replace('#^img/#', '', $f['ruta']);
  foreach ($porId as &$m) $m['foto'] = $m['fotos'][0] ?? 'taller.jpg';
  return array_values($porId);
}

/* La máquina publicada de la dirección «plataforma-de-tijera-12-m-1», o null.
   Se busca por el número del final; el nombre de delante es para que la
   dirección se lea bien (y para los buscadores). */
function maquina_por_direccion(string $direccion, string $idioma): ?array
{
  if (!preg_match('/-(\d+)$/', $direccion, $p)) return null;
  foreach (maquinas($idioma) as $m) {
    if ($m['id'] === (int) $p[1]) return $m;
  }
  return null;
}

/* Servicios publicados con sus textos y tarifas, por tipo:
   ['elevacion_operador' => [...], 'transporte' => [...], ...] */
function servicios(string $idioma): array
{
  $filas = consultar(
    "SELECT s.id, s.tipo, s.precio_consultar, s.estado_publicacion,
            COALESCE(t.nombre, es.nombre) AS nombre,
            COALESCE(t.titulo_seo, es.titulo_seo) AS titulo_seo,
            COALESCE(t.resumen, es.resumen) AS resumen,
            COALESCE(t.descripcion, es.descripcion) AS descripcion,
            COALESCE(t.puntos_incluye, es.puntos_incluye) AS puntos_incluye
       FROM servicios s
       JOIN servicio_textos es ON es.servicio_id = s.id AND es.idioma = 'es'
       LEFT JOIN servicio_textos t ON t.servicio_id = s.id AND t.idioma = ?
      WHERE s.estado_publicacion = 'publicada'
      ORDER BY s.id",
    [$idioma]
  );
  $tarifas = consultar('SELECT id, servicio_id, clave, tarifa, unidad, principal FROM servicio_tarifas ORDER BY servicio_id, id');
  $servicios = [];
  foreach ($filas as $s) {
    $s['puntos'] = array_values(array_filter(array_map('trim', explode("\n", (string) $s['puntos_incluye']))));
    $s['tarifas'] = [];
    foreach ($tarifas as $t) {
      if ((int) $t['servicio_id'] !== (int) $s['id']) continue;
      $t['tarifa'] = (float) $t['tarifa'];
      $s['tarifas'][$t['clave'] . '_' . $t['unidad']] = $t;
      if ($t['principal']) $s['principal'] = $t;
    }
    $servicios[$s['tipo']] = $s;
  }
  return $servicios;
}

/* Trabajos que se enseñan en Inicio, con su primera foto */
function trabajos_inicio(string $idioma): array
{
  return consultar(
    "SELECT tr.id, tr.municipio, tr.anio,
            COALESCE(t.titulo, es.titulo) AS titulo,
            COALESCE(st.nombre, ses.nombre) AS servicio,
            (SELECT f.ruta FROM trabajo_fotos f WHERE f.trabajo_id = tr.id ORDER BY f.orden LIMIT 1) AS foto
       FROM trabajos tr
       JOIN trabajo_textos es ON es.trabajo_id = tr.id AND es.idioma = 'es'
       LEFT JOIN trabajo_textos t ON t.trabajo_id = tr.id AND t.idioma = ?
       JOIN servicio_textos ses ON ses.servicio_id = tr.servicio_id AND ses.idioma = 'es'
       LEFT JOIN servicio_textos st ON st.servicio_id = tr.servicio_id AND st.idioma = ?
      WHERE tr.visible_inicio = TRUE
      ORDER BY tr.anio DESC, tr.id DESC",
    [$idioma, $idioma]
  );
}

/* Unidad de una tarifa como se escribe detrás del precio: «/ día», «/ km»... */
function por_unidad(string $unidad): string
{
  return ['hora' => '/ hora', 'dia' => '/ día', 'km' => '/ km', 'trayecto' => '/ trayecto'][$unidad] ?? '';
}

/* Línea de precio de la tarjeta de un servicio: la tarifa principal
   («Desde 54,45 € / hora IVA incl.») o «Precio: consultar» */
function precio_servicio(array $servicio): string
{
  if ($servicio['precio_consultar'] || empty($servicio['principal'])) {
    return '<p class="tarjeta__precio tarjeta__precio--consultar">Precio: consultar <small>según el trabajo</small></p>';
  }
  $p = $servicio['principal'];
  $desde = count($servicio['tarifas']) > 1 && $p['unidad'] === 'hora' ? 'Desde ' : '';
  return '<p class="tarjeta__precio">' . $desde . e(euros($p['tarifa'])) . ' <small>' . e(por_unidad($p['unidad'])) . ' IVA incl.</small></p>';
}
