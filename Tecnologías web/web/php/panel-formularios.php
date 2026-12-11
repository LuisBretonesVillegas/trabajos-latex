<?php
/* =====================================================================
   Hermagas SL : Formularios del panel del Administrador
   Cada página de admin/ con formulario empieza llamando a su función:

       procesar_formulario_panel('maquinas', 'maquinas-editar.php');

   Si la petición es POST (se ha enviado el formulario):
     1. comprueba el token CSRF (que el envío viene de nuestra página),
     2. si es «Eliminar», borra el registro (o explica por qué no se puede),
     3. si no, valida todos los campos con los MISMOS filtros que el
        navegador (php/validacion.php) y guarda con php/panel.php,
     4. y redirige: después de guardar, al formulario de ese registro con
        el aviso «Guardado»; después de borrar, al listado.
   Si algo está mal, la página se vuelve a enseñar con los errores de cada
   campo (rechazar(), php/respuesta.php).
   ===================================================================== */

require_once RAIZ . '/php/panel.php';

/* Página del listado de cada colección (adonde se vuelve al borrar) */
const LISTADOS = [
  'maquinas' => 'catalogo.php', 'servicios' => 'catalogo.php', 'trabajos' => 'trabajos.php',
  'clientes' => 'clientes.php', 'presupuestos' => 'presupuestos.php', 'pedidos' => 'pedidos.php',
  'alquileres' => 'alquileres.php',
];

/* Formulario «Editar...» del que se guarda cada colección */
const EDICIONES = [
  'maquinas' => 'maquinas-editar.php', 'servicios' => 'servicios-editar.php', 'trabajos' => 'trabajos-editar.php',
  'clientes' => 'clientes-editar.php', 'presupuestos' => 'presupuestos-responder.php',
  'pedidos' => 'pedidos-estado.php', 'alquileres' => 'alquileres-editar.php',
];

/* El id del registro que se edita (campo oculto «id»), o null si es un alta.
   Si llega un id que no existe, se para: el formulario no lo puede mandar. */
function id_enviado(string $coleccion, bool $esAlta): ?int
{
  if ($esAlta) return null;
  $id = campo('id');
  if (!ctype_digit($id) || panel_registro($coleccion, (int) $id) === null) {
    avisar('Elija de la lista el registro que quiere cambiar.', 'error');
    redirigir(EDICIONES[$coleccion]);
  }
  return (int) $id;
}

/* Casilla marcada: llega con su valor; sin marcar, no llega */
function casilla(string $nombre): bool
{
  return campo($nombre) !== '';
}

function procesar_formulario_panel(string $coleccion, bool $esAlta = false): void
{
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
  /* Primero, que sea el Administrador. El marco del panel también lo
     comprueba, pero se abre DESPUÉS de procesar el formulario: sin esta
     línea, cualquiera con una sesión podría enviar un POST y cambiar datos. */
  requerir_rol('administrador', 'acceso.php');
  if (!token_valido()) {
    rechazar($coleccion, [], [], 'La página ha caducado. Vuelva a intentarlo.');
    return;
  }
  $id = id_enviado($coleccion, $esAlta);

  /* ---- Eliminar ---- */
  if (campo('accion') === 'borrar') {
    if (!casilla('confirmar')) {
      avisar('Marque la casilla de confirmación para eliminar.', 'error');
      redirigir(EDICIONES[$coleccion] . "?id=$id");
    }
    $motivo = match ($coleccion) {
      'maquinas'     => borrar_maquina($id),
      'servicios'    => borrar_servicio($id),
      'trabajos'     => borrar_trabajo($id),
      'clientes'     => borrar_cliente($id),
      'presupuestos' => borrar_presupuesto($id),
      'alquileres'   => borrar_alquiler($id),
      default        => 'Esto no se puede eliminar.',
    };
    if ($motivo !== '') {
      avisar($motivo, 'error');
      redirigir(EDICIONES[$coleccion] . "?id=$id");
    }
    avisar('Eliminado.');
    redirigir(LISTADOS[$coleccion]);
  }

  /* ---- Guardar ---- */
  $resultado = match ($coleccion) {
    'maquinas'     => formulario_maquina($id),
    'servicios'    => formulario_servicio($id),
    'trabajos'     => formulario_trabajo($id),
    'clientes'     => formulario_cliente($id),
    'presupuestos' => formulario_presupuesto($id),
    'pedidos'      => formulario_pedido($id),
    'alquileres'   => formulario_alquiler($id),
  };
  /* Cada formulario_...() devuelve [id guardado, aviso] o null si lo ha rechazado */
  if ($resultado === null) return;
  [$guardado, $aviso] = $resultado;
  avisar($aviso);
  redirigir(EDICIONES[$coleccion] . "?id=$guardado");
}

/* Rechaza el formulario devolviendo lo escrito; el id va también, para que
   js/panel.js vuelva a abrir el mismo registro */
function rechazar_panel(string $coleccion, ?int $id, array $datos, array $errores, string $aviso = ''): void
{
  if ($id !== null) $datos['id'] = (string) $id;
  rechazar($coleccion, $datos, $errores, $aviso);
}

/* ---------- Máquinas ---------- */

function formulario_maquina(?int $id): ?array
{
  $reglas = [
    'nombre'              => ['texto', 'maximo' => 120, 'falta' => 'Escriba el nombre de la máquina.'],
    'tipo'                => ['lista', 'opciones' => array_keys(TIPOS_MAQUINA)],
    'anio'                => 'anio',
    'marca'               => ['texto', 'opcional' => true, 'maximo' => 60],
    'modelo'              => ['texto', 'opcional' => true, 'maximo' => 60],
    'estado'              => ['lista', 'opciones' => ['nueva', 'segunda_mano_revisada']],
    'modalidad'           => ['lista', 'opciones' => array_keys(MODALIDADES)],
    'precio_venta'        => ['precio', 'opcional' => true],
    'precio_alquiler_dia' => ['precio', 'opcional' => true],
    'descripcion'         => ['mensaje', 'opcional' => true, 'maximo' => 600],
    'estado_publicacion'  => ['lista', 'opciones' => ['borrador', 'publicada', 'oculta', 'vendida_alquilada']],
  ];
  for ($n = 1; $n <= 5; $n++) {
    $reglas["caracteristica_dato_$n"] = ['texto', 'opcional' => true, 'maximo' => 60];
    $reglas["caracteristica_valor_$n"] = ['texto', 'opcional' => true, 'maximo' => 60];
  }
  [$d, $errores] = validar($reglas);
  $d['precio_consultar'] = casilla('precio_consultar');
  $d['destacada'] = casilla('destacada');

  /* Precio según la modalidad, salvo «Precio: consultar» */
  if (!$d['precio_consultar']) {
    if (in_array($d['modalidad'], ['venta', 'ambas'], true) && $d['precio_venta'] === '' && !isset($errores['precio_venta'])) {
      $errores['precio_venta'] = 'Escriba el precio de venta o marque «Precio: consultar».';
    }
    if (in_array($d['modalidad'], ['alquiler', 'ambas'], true) && $d['precio_alquiler_dia'] === '' && !isset($errores['precio_alquiler_dia'])) {
      $errores['precio_alquiler_dia'] = 'Escriba el precio por día o marque «Precio: consultar».';
    }
  }

  /* Cada característica necesita su dato y su valor */
  $caracteristicas = [];
  for ($n = 1; $n <= 5; $n++) {
    $dato = $d["caracteristica_dato_$n"];
    $valor = $d["caracteristica_valor_$n"];
    if ($dato !== '' && $valor === '') $errores["caracteristica_valor_$n"] = 'Escriba el valor de este dato.';
    if ($dato === '' && $valor !== '') $errores["caracteristica_dato_$n"] = 'Escriba qué dato es (ej.: Altura de trabajo).';
    $caracteristicas[$n] = [$dato, $valor];
  }

  /* Fotos: hasta 8 en total, contando las que ya tiene */
  $quitar = casilla('quitar_fotos');
  $actuales = $id === null || $quitar ? 0 : count(panel_registro('maquinas', $id)['fotos']);
  [$fotos, $errorFotos] = fotos_recibidas('fotos', 8 - $actuales);
  if ($errorFotos !== '') $errores['fotos[]'] = $errorFotos;

  if ($errores) {
    rechazar_panel('maquinas', $id, $d, $errores);
    return null;
  }
  $guardado = guardar_maquina($id, $d, $caracteristicas, $fotos, $quitar);
  return [$guardado, $id === null ? 'Máquina dada de alta.' : 'Cambios guardados.'];
}

/* ---------- Servicios ---------- */

function formulario_servicio(?int $id): ?array
{
  [$d, $errores] = validar([
    'tipo'               => ['lista', 'opciones' => ['elevacion_operador', 'transporte', 'reparacion_montaje']],
    'nombre'             => ['texto', 'maximo' => 100, 'falta' => 'Escriba el nombre del servicio.'],
    'titulo_seo'         => ['texto', 'opcional' => true, 'maximo' => 150],
    'descripcion'        => ['mensaje', 'maximo' => 900, 'falta' => 'Escriba la descripción (al menos 10 caracteres).'],
    'puntos_incluye'     => ['mensaje', 'opcional' => true, 'maximo' => 400],
    'tarifa'             => ['precio', 'opcional' => true],
    'unidad_tarifa'      => ['lista', 'opcional' => true, 'opciones' => ['hora', 'dia', 'km', 'trayecto']],
    'estado_publicacion' => ['lista', 'opciones' => ['borrador', 'publicada', 'oculta']],
  ]);
  $d['precio_consultar'] = casilla('precio_consultar');
  if (!isset($errores['descripcion']) && str_word_count($d['descripcion'], 0, 'áéíóúüñÁÉÍÓÚÜÑ') > 120) {
    $errores['descripcion'] = 'La descripción no puede tener más de 120 palabras.';
  }
  if ($d['tarifa'] !== '' && $d['unidad_tarifa'] === '' && !isset($errores['unidad_tarifa'])) $errores['unidad_tarifa'] = 'Elija por qué se cobra la tarifa.';
  if (!$d['precio_consultar'] && $d['tarifa'] === '' && !isset($errores['tarifa'])) $errores['tarifa'] = 'Escriba la tarifa o marque «Precio: consultar».';
  /* Hay un servicio de cada tipo (cada uno tiene su página en la web) */
  if (!isset($errores['tipo']) && consultar_una('SELECT id FROM servicios WHERE tipo = ? AND id <> ?', [$d['tipo'], $id ?? 0])) {
    $errores['tipo'] = 'Ya hay un servicio de este tipo: cámbielo en «Editar servicios».';
  }
  if ($errores) {
    rechazar_panel('servicios', $id, $d, $errores);
    return null;
  }
  return [guardar_servicio($id, $d), $id === null ? 'Servicio dado de alta.' : 'Cambios guardados.'];
}

/* ---------- Trabajos destacados ---------- */

function formulario_trabajo(?int $id): ?array
{
  [$d, $errores] = validar([
    'titulo'         => ['texto', 'maximo' => 120, 'falta' => 'Escriba el título del trabajo.'],
    'servicio_id'    => ['lista', 'opciones' => ['elevacion_operador', 'transporte', 'reparacion_montaje']],
    'municipio'      => ['texto', 'opcional' => true, 'maximo' => 80],
    'anio'           => ['anio', 'opcional' => true],
    'descripcion'    => ['mensaje', 'opcional' => true, 'maximo' => 300],
    'nombre_cliente' => ['texto', 'opcional' => true, 'maximo' => 120],
  ]);
  $d['autoriza_nombre'] = casilla('autoriza_nombre');
  $d['visible_inicio'] = casilla('visible_inicio');
  if (!isset($errores['servicio_id']) && !consultar_una('SELECT id FROM servicios WHERE tipo = ?', [$d['servicio_id']])) {
    $errores['servicio_id'] = 'Ese servicio no existe.';
  }
  $quitar = casilla('quitar_fotos');
  $actuales = $id === null || $quitar ? 0 : count(panel_registro('trabajos', $id)['fotos']);
  [$fotos, $errorFotos] = fotos_recibidas('fotos', 4 - $actuales);
  if ($errorFotos !== '') $errores['fotos[]'] = $errorFotos;
  if ($id === null && !$fotos && $errorFotos === '') $errores['fotos[]'] = 'Suba al menos una foto del trabajo.';
  if ($errores) {
    rechazar_panel('trabajos', $id, $d, $errores);
    return null;
  }
  return [guardar_trabajo($id, $d, $fotos, $quitar), $id === null ? 'Trabajo dado de alta.' : 'Cambios guardados.'];
}

/* ---------- Clientes ---------- */

function formulario_cliente(?int $id): ?array
{
  $reglas = [
    'razon_social'     => 'razon',
    'cif'              => 'cif',
    'contacto'         => 'persona',
    'telefono'         => 'telefono',
    'login'            => 'correo',
    'como_nos_conocio' => ['lista', 'opcional' => true, 'opciones' => ['google', 'recomendacion', 'otro']],
  ];
  if ($id === null) $reglas['password'] = 'clave-nueva';
  [$d, $errores] = validar($reglas);
  $d['activo'] = casilla('activo');
  if (!isset($errores['login']) && login_ocupado($d['login'], $id)) $errores['login'] = 'Ya hay una cuenta con este correo.';
  /* El CIF es único en la tabla clientes: se avisa antes de que falle al guardar */
  if (!isset($errores['cif']) && consultar_una('SELECT id FROM clientes WHERE cif = ? AND id <> ?', [$d['cif'], $id ?? 0])) {
    $errores['cif'] = 'Ya hay un cliente con este CIF o NIF.';
  }
  if ($errores) {
    rechazar_panel('clientes', $id, $d, $errores);
    return null;
  }
  return [guardar_cliente($id, $d), $id === null ? 'Cliente dado de alta. Ya puede entrar con su correo y la contraseña.' : 'Cambios guardados.'];
}

/* ---------- Presupuestos ---------- */

function formulario_presupuesto(int $id): ?array
{
  $actual = panel_registro('presupuestos', $id);
  if (in_array($actual['estado'], ['aceptado', 'cerrado_sin_acuerdo'], true)) {
    rechazar_panel('presupuestos', $id, [], [], 'Este presupuesto ya está ' . mb_strtolower(ESTADOS_PANEL[$actual['estado']][0]) . ': no se puede cambiar.');
    return null;
  }
  if (campo('accion') === 'cerrar') {
    cerrar_presupuesto($id);
    return [$id, 'Solicitud cerrada sin acuerdo.'];
  }
  [$d, $errores] = validar([
    'importe'       => 'precio',
    'validez_hasta' => 'fecha',
    'condicion'     => ['lista', 'opciones' => ['estandar', 'cliente_habitual', 'pack']],
    'respuesta'     => ['mensaje', 'maximo' => 1000, 'falta' => 'Escriba un mensaje para el cliente (al menos 10 caracteres).'],
    'nota_interna'  => ['mensaje', 'opcional' => true, 'maximo' => 1000],
  ]);
  if ($errores) {
    rechazar_panel('presupuestos', $id, $d, $errores);
    return null;
  }
  responder_presupuesto($id, $d);
  return [$id, 'Presupuesto enviado. El cliente ya lo ve en «Mis presupuestos».'];
}

/* ---------- Pedidos ---------- */

function formulario_pedido(int $id): ?array
{
  [$d, $errores] = validar(['estado' => ['lista', 'opciones' => ['pagado', 'en_preparacion', 'entregado']]]);
  if ($errores) {
    rechazar_panel('pedidos', $id, $d, $errores);
    return null;
  }
  cambiar_estado_pedido($id, $d['estado']);
  return [$id, 'Estado guardado: ' . ESTADOS_PANEL[$d['estado']][0] . '.'];
}

/* ---------- Alquileres ---------- */

function formulario_alquiler(?int $id): ?array
{
  $reglas = ['estado' => ['lista', 'opciones' => ['reservado', 'en_curso', 'finalizado']]];
  if ($id === null) {
    $reglas['item_id'] = ['lista', 'opciones' => array_map('strval', array_column(alquileres_por_registrar(), 'id'))];
  } else {
    $reglas['fecha_inicio'] = 'fecha-cualquiera';
    $reglas['fecha_fin'] = 'fecha-cualquiera';
  }
  [$d, $errores] = validar($reglas);
  if ($id !== null && !$errores && $d['fecha_fin'] < $d['fecha_inicio']) $errores['fecha_fin'] = 'La fecha final no puede ser anterior a la inicial.';
  if ($errores) {
    rechazar_panel('alquileres', $id, $d, $errores);
    return null;
  }
  return [guardar_alquiler($id, $d), $id === null ? 'Alquiler registrado.' : 'Cambios guardados.'];
}
