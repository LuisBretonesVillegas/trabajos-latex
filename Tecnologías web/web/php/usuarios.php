<?php
/* =====================================================================
   Hermagas SL · Usuarios: entrar, crear cuenta, salir y permisos
   Quién ha entrado se guarda en $_SESSION['usuario']:
       ['id' => 2, 'rol' => 'cliente', 'nombre' => 'María López Ruiz',
        'login' => 'maria@almanzora.es']
   Los roles son los de la tabla usuarios: 'cliente' y 'administrador'.
   Un visitante es quien no ha entrado (usuario() devuelve null).
   ===================================================================== */

/* Fuerza bruta: fallos que se permiten en VENTANA_FALLOS segundos.
   Se cuentan en la base de datos (tabla intentos_acceso), por usuario y por
   dirección IP: si se contaran en la sesión, bastaría con borrar la cookie.
   Tercera revisión de seguridad (30/11/2026): antes eran 5 fallos contra un
   usuario DESDE DONDE FUERA, así que cualquiera podía dejar fuera al dueño
   de una cuenta (o a admin) fallando 5 veces adrede. Ahora los 5 cuentan
   desde una misma IP; el dueño, desde la suya, sigue entrando. El tope
   alto por usuario frena a quien pruebe desde muchas IP a la vez. */
const FALLOS_POR_USUARIO_E_IP = 5;   // contra un mismo usuario desde una misma IP
const FALLOS_POR_USUARIO = 50;       // contra un mismo usuario, sumando todas las IP
const FALLOS_POR_IP = 20;            // desde una misma IP, contra los usuarios que sean
const VENTANA_FALLOS = 15 * 60;      // 15 minutos

/* Hash de una contraseña al azar que nadie conoce. Si el usuario no existe,
   se comprueba la contraseña contra este, para que la respuesta tarde lo
   mismo que con un usuario que sí existe: si no, el tiempo de respuesta
   delataba qué correos tienen cuenta (unos 30 ms frente a unos 140 ms). */
const HASH_FALSO = '$2y$10$ULSMj9o3J8sNvVqfKvijye5iTzJJrdjiHkyHIDUozf3YoJ53DYhNq';
const SESION_MAXIMA = 2 * 3600;  // sin actividad durante 2 h, hay que volver a entrar

/* El usuario que ha entrado, o null */
function usuario(): ?array
{
  $u = $_SESSION['usuario'] ?? null;
  if ($u && time() - ($_SESSION['ultima_actividad'] ?? 0) > SESION_MAXIMA) {
    cerrar_sesion();
    return null;
  }
  if ($u) $_SESSION['ultima_actividad'] = time();
  return $u;
}

/* Corta la página si quien la pide no tiene el rol necesario y le manda
   a la página de acceso, que le devolverá aquí al entrar. */
function requerir_rol(string $rol, string $acceso): array
{
  $u = usuario();
  if (!$u || $u['rol'] !== $rol) {
    avisar($u ? ($rol === 'administrador' ? 'Esta página es solo para la administración.' : 'Esta página es solo para clientes.') : 'Entre con su cuenta para ver esta página.', 'error');
    redirigir($acceso . '?volver=' . urlencode($_SERVER['REQUEST_URI']));
  }
  return $u;
}

/* Solo se vuelve a direcciones de nuestra propia web (empiezan por / y no
   por //), para que nadie pueda usar el enlace de acceso para mandar a
   otra web después de entrar (redirección abierta). */
function direccion_vuelta(string $por_defecto): string
{
  $volver = $_GET['volver'] ?? $_POST['volver'] ?? '';
  if (!is_string($volver)) return $por_defecto;   // volver[]=... llega como lista
  /* Empieza por una sola «/» y no lleva espacios ni «\»: los navegadores
     leen «/\otra-web.com» como «//otra-web.com», que es OTRA web
     (fallo encontrado en la revisión de seguridad del 30/11/2026). */
  /* Además, solo caracteres ASCII visibles: nuestras direcciones lo son
     siempre (lo demás va codificado con %), y así no se cuela ningún
     carácter raro que algún navegador pudiera leer como «/» */
  return preg_match('#^/(?![/\\\\])[!-\[\]-~]*$#', $volver) ? $volver : $por_defecto;
}

function iniciar_sesion(array $fila, string $nombre): void
{
  session_regenerate_id(true);   // identificador de sesión nuevo al entrar (evita robos de sesión)
  $_SESSION['usuario'] = ['id' => (int) $fila['id'], 'rol' => $fila['rol'], 'nombre' => $nombre, 'login' => $fila['login']];
  $_SESSION['ultima_actividad'] = time();

  /* Idioma del cliente: si ya ha elegido uno en esta visita, se guarda en su
     cuenta; si no, se usa el que tenía guardado (php/idioma.php) */
  if ($fila['rol'] === 'cliente') {
    $elegido = $_SESSION['idioma'] ?? $_COOKIE['idioma'] ?? null;
    if (is_string($elegido) && isset(IDIOMAS[$elegido])) {
      ejecutar('UPDATE usuarios SET idioma = ? WHERE id = ?', [$elegido, $fila['id']]);
    } elseif (isset(IDIOMAS[$fila['idioma'] ?? ''])) {
      $_SESSION['idioma'] = $fila['idioma'];
    }
  }
}

function cerrar_sesion(): void
{
  $cesta = $_SESSION['cesta'] ?? null;     // la cesta se conserva al salir
  $idioma = $_SESSION['idioma'] ?? null;   // y el idioma elegido
  $_SESSION = [];
  session_regenerate_id(true);
  $_SESSION['token'] = bin2hex(random_bytes(32));
  if ($cesta) $_SESSION['cesta'] = $cesta;
  if ($idioma) $_SESSION['idioma'] = $idioma;
}

/* Comprueba usuario y contraseña. Devuelve la fila del usuario o un
   mensaje de error. El mensaje es el mismo si el usuario no existe o si
   la contraseña está mal, para no revelar qué cuentas existen. */
function comprobar_acceso(string $login, string $clave, string $rol)
{
  $ip = $_SERVER['REMOTE_ADDR'] ?? '';
  $desde = date('Y-m-d H:i:s', time() - VENTANA_FALLOS);
  /* Los intentos viejos ya no cuentan: se borran para que la tabla no crezca */
  ejecutar('DELETE FROM intentos_acceso WHERE momento < ?', [$desde]);

  /* El intento se apunta ANTES de comprobar nada, y luego se cuentan los
     apuntados hasta él (id <= el suyo). Antes se contaba primero y se
     apuntaba después: 30 intentos lanzados a la vez veían todos «0 fallos»
     y se probaban 28 contraseñas en lugar de 5 (carrera, tercera revisión de
     seguridad del 30/11/2026). Así, el sexto que llega ve 6 y se para. */
  ejecutar('INSERT INTO intentos_acceso (ip, login) VALUES (?, ?)', [$ip, $login]);
  $intento = (int) bd()->lastInsertId();
  $fallos = consultar_una(
    'SELECT SUM(login = ? AND ip = ?) AS desde_aqui, SUM(login = ?) AS del_usuario, SUM(ip = ?) AS de_la_ip
       FROM intentos_acceso WHERE (login = ? OR ip = ?) AND momento >= ? AND id <= ?',
    [$login, $ip, $login, $ip, $login, $ip, $desde, $intento]);
  if ((int) $fallos['desde_aqui'] > FALLOS_POR_USUARIO_E_IP || (int) $fallos['del_usuario'] > FALLOS_POR_USUARIO
      || (int) $fallos['de_la_ip'] > FALLOS_POR_IP) {
    return 'Demasiados intentos fallidos. Espere 15 minutos y vuelva a probar.';
  }

  $fila = consultar_una('SELECT id, login, password_hash, rol, activo, idioma FROM usuarios WHERE login = ? AND rol = ?', [$login, $rol]);
  /* password_verify se hace siempre, también si el usuario no existe (HASH_FALSO) */
  $correcta = password_verify($clave, $fila['password_hash'] ?? HASH_FALSO);
  if (!$fila || !$correcta) {
    return $rol === 'cliente' ? 'El correo o la contraseña no son correctos.' : 'El usuario o la contraseña no son correctos.';
  }
  /* Ha acertado: se olvidan sus fallos desde esta IP (los de otras IP
     siguen contando: si no, el dueño, al entrar, le daría al atacante
     otros 5 intentos) */
  ejecutar('DELETE FROM intentos_acceso WHERE login = ? AND ip = ?', [$login, $ip]);
  if (!$fila['activo']) {
    return 'Esta cuenta está desactivada. Llámenos al 950 00 00 00 si necesita usarla.';
  }
  /* Si PHP recomienda un hash más fuerte que el guardado, se actualiza ahora que tenemos la contraseña */
  if (password_needs_rehash($fila['password_hash'], PASSWORD_DEFAULT)) {
    ejecutar('UPDATE usuarios SET password_hash = ? WHERE id = ?', [password_hash($clave, PASSWORD_DEFAULT), $fila['id']]);
  }
  return $fila;
}

/* Formulario «Entrar» de clientes (acceso.php y acceso-cesta.php).
   Si va bien, entra y redirige; si no, deja la respuesta para la página. */
function procesar_entrar_cliente(string $destino): void
{
  [$datos, $errores] = validar(['login' => 'correo', 'password' => 'clave']);
  if ($errores) {
    rechazar('entrar', $datos, $errores);
    return;
  }
  $resultado = comprobar_acceso($datos['login'], $datos['password'], 'cliente');
  if (is_string($resultado)) {
    rechazar('entrar', $datos, [], $resultado);
    return;
  }
  $cliente = consultar_una('SELECT contacto FROM clientes WHERE id = ?', [$resultado['id']]);
  iniciar_sesion($resultado, $cliente['contacto'] ?? $resultado['login']);
  redirigir(direccion_vuelta($destino));
}

/* Formulario «Crear una cuenta» */
function procesar_registro(string $destino): void
{
  [$datos, $errores] = validar([
    'razon_social'      => 'razon',
    'cif'               => 'cif',
    'contacto'          => 'persona',
    'telefono'          => 'telefono',
    'login'             => 'correo',
    'password'          => 'clave-nueva',
    'password_repetida' => ['repetir', 'igual_a' => 'password'],
    'privacidad'        => 'casilla',
  ]);
  /* Robot (campo trampa relleno): no se crea nada y se le da un error genérico */
  if (es_robot()) {
    rechazar('crear', [], [], 'La página ha caducado. Vuelva a intentarlo.');
    return;
  }
  /* Que el correo y el CIF no estén ya registrados (son únicos en la base de datos) */
  if (!isset($errores['login']) && consultar_una('SELECT id FROM usuarios WHERE login = ?', [$datos['login']])) {
    $errores['login'] = 'Ya hay una cuenta con este correo. Entre con ella o recupere la contraseña.';
  }
  if (!isset($errores['cif']) && consultar_una('SELECT id FROM clientes WHERE cif = ?', [$datos['cif']])) {
    $errores['cif'] = 'Ya hay una cuenta con este CIF o NIF. Si es suya, entre con ella.';
  }
  if ($errores) {
    rechazar('crear', $datos, $errores);
    return;
  }

  /* usuarios y clientes van juntos: o se crean los dos o ninguno */
  try {
    $id = en_transaccion(function (PDO $pdo) use ($datos) {
      ejecutar('INSERT INTO usuarios (login, password_hash, rol, idioma) VALUES (?, ?, ?, ?)',
        [$datos['login'], password_hash($datos['password'], PASSWORD_DEFAULT), 'cliente', idioma()]);
      $id = (int) $pdo->lastInsertId();
      ejecutar('INSERT INTO clientes (id, razon_social, cif, contacto, telefono) VALUES (?, ?, ?, ?, ?)',
        [$id, $datos['razon_social'], $datos['cif'], $datos['contacto'], $datos['telefono']]);
      return $id;
    });
  } catch (PDOException $error) {
    /* Dos altas iguales a la vez (doble clic, o un programa): las dos pasan
       la comprobación de arriba y la base de datos rechaza la segunda (1062:
       valor repetido en una clave única). Antes salía un error de PHP con la
       consulta; ahora, el mismo aviso que si ya existiera (tercera revisión
       de seguridad del 30/11/2026). */
    if (($error->errorInfo[1] ?? null) !== 1062) throw $error;
    $campo = str_contains($error->getMessage(), 'uq_clientes_cif') ? 'cif' : 'login';
    rechazar('crear', $datos, [$campo => $campo === 'cif'
      ? 'Ya hay una cuenta con este CIF o NIF. Si es suya, entre con ella.'
      : 'Ya hay una cuenta con este correo. Entre con ella o recupere la contraseña.']);
    return;
  }

  iniciar_sesion(['id' => $id, 'rol' => 'cliente', 'login' => $datos['login']], $datos['contacto']);
  avisar('Cuenta creada. Ya puede pedir presupuestos y seguir sus pedidos desde aquí.');
  redirigir(direccion_vuelta($destino));
}

/* Formulario de acceso de la administración */
function procesar_entrar_admin(string $destino): void
{
  [$datos, $errores] = validar(['login' => 'usuario', 'password' => 'clave']);
  if ($errores) {
    rechazar('entrar', $datos, $errores);
    return;
  }
  $resultado = comprobar_acceso($datos['login'], $datos['password'], 'administrador');
  if (is_string($resultado)) {
    rechazar('entrar', $datos, [], $resultado);
    return;
  }
  $admin = consultar_una('SELECT nombre FROM administradores WHERE id = ?', [$resultado['id']]);
  iniciar_sesion($resultado, $admin['nombre'] ?? 'Administración');
  redirigir(direccion_vuelta($destino));
}
