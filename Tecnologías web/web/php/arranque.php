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
require __DIR__ . '/funciones.php';
require __DIR__ . '/idioma.php';
require __DIR__ . '/bd.php';
require __DIR__ . '/sesion.php';
require __DIR__ . '/respuesta.php';
require __DIR__ . '/validacion.php';
require __DIR__ . '/usuarios.php';
require __DIR__ . '/cesta.php';

/* En el ordenador de desarrollo se ven los errores de PHP en la página;
   en el hosting, no (se guardan en el registro del servidor). */
ini_set('display_errors', $CONFIG['depuracion'] ? '1' : '0');
error_reporting(E_ALL);
