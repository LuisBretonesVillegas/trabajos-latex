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

function token_valido(): bool
{
  return hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''));
}
