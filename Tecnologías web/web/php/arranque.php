<?php
/* =====================================================================
   Hermagas SL · Arranque común
   Todas las páginas .php empiezan con:
       require __DIR__ . '/php/arranque.php';
   y este fichero deja preparado lo que necesitan: la configuración,
   las funciones de ayuda, la conexión a la base de datos (se abre solo
   la primera vez que se usa) y la sesión del usuario.
   ===================================================================== */

declare(strict_types=1);

/* RAIZ: la carpeta web/ en el disco. Sirve para incluir ficheros sin
   depender de en qué subcarpeta esté la página (admin/, cliente/...). */
define('RAIZ', dirname(__DIR__));

require __DIR__ . '/config.php';

/* En el ordenador de desarrollo se ven los errores de PHP en la página;
   en el hosting, no (se guardan en el registro del servidor). Va antes que
   el resto para que valga también para sus errores. */
ini_set('display_errors', $CONFIG['depuracion'] ? '1' : '0');
error_reporting(E_ALL);

/* ---- Cabeceras de seguridad (revisión de seguridad del 30/11/2026) ----
   NONCE: un número al azar distinto en cada petición. El único <script>
   escrito dentro de la página (el de los avisos, php/respuesta.php) lo
   lleva, y la política de contenido (CSP) solo deja ejecutar guiones de
   nuestra web o con ese número: si alguien consiguiera colar un <script>
   en una página, el navegador no lo ejecutaría (defensa contra XSS). */
define('NONCE', base64_encode(random_bytes(16)));
header_remove('X-Powered-By');                       // no anunciar la versión de PHP
header('X-Content-Type-Options: nosniff');           // el navegador no «adivina» el tipo de un fichero
header('X-Frame-Options: SAMEORIGIN');               // ninguna otra web puede meter la nuestra en un marco
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-" . NONCE . "'; "
     . "style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; "
     . "img-src 'self' data:; connect-src 'self'; object-src 'none'; base-uri 'self'; "
     . "form-action 'self'; frame-ancestors 'self'");

require __DIR__ . '/funciones.php';
require __DIR__ . '/idioma.php';
require __DIR__ . '/bd.php';
require __DIR__ . '/sesion.php';
require __DIR__ . '/respuesta.php';
require __DIR__ . '/validacion.php';
require __DIR__ . '/usuarios.php';
require __DIR__ . '/cesta.php';
