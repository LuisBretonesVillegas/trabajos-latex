<?php
/* =====================================================================
   Hermagas SL · Sesión del usuario
   Una «sesión» es la forma de que el servidor recuerde a un visitante de
   una página a otra: PHP le da una cookie con un identificador y guarda
   en el servidor lo que pongamos en $_SESSION (quién ha entrado, la
   cesta...). El navegador solo tiene el identificador, nunca los datos.
   ===================================================================== */

session_set_cookie_params([
  'httponly' => true,     // el JavaScript de la página no puede leer la cookie
  'samesite' => 'Lax',    // otra web no puede enviar formularios en nombre del usuario
  'secure'   => !empty($_SERVER['HTTPS']),
]);
/* Modo estricto: PHP no acepta un identificador de sesión que no haya creado
   él. Así nadie puede «regalar» a otro un identificador elegido por él y
   esperar a que entre (fijación de sesión). */
ini_set('session.use_strict_mode', '1');
session_name('hermagas');
session_start();

/* Token contra CSRF: un valor secreto por sesión que va oculto en cada
   formulario. Si una petición POST no lo trae, no viene de nuestra web. */
if (empty($_SESSION['token'])) {
  $_SESSION['token'] = bin2hex(random_bytes(32));
}

function campo_token(): string
{
  return '<input type="hidden" name="token" value="' . e($_SESSION['token']) . '">';
}

/* Campo trampa contra robots (revisión de seguridad del 30/11/2026).
   Un campo «web» que las personas no ven (css: .campo-trampa) ni alcanzan
   con el tabulador. Los programas que rellenan formularios solos lo
   rellenan; si llega con algo, la petición se descarta (es_robot()). */
function campo_trampa(): string
{
  return '<div class="campo-trampa" aria-hidden="true"><label for="campo-web">' . t('Deje este campo vacío') . '</label>'
       . '<input id="campo-web" name="web" type="text" tabindex="-1" autocomplete="off"></div>';
}

function es_robot(): bool
{
  return campo('web') !== '';
}

/* $enviado: el token que trae la petición (por defecto, el del formulario) */
function token_valido(mixed $enviado = null): bool
{
  $enviado ??= $_POST['token'] ?? '';
  return is_string($enviado) && hash_equals($_SESSION['token'], $enviado);
}
