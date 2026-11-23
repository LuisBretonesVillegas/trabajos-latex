<?php
/* =====================================================================
   Hermagas SL · Configuración
   Valores para el ordenador de desarrollo (XAMPP): MariaDB en el propio
   equipo, usuario root sin contraseña.
   En el hosting, los datos de su base de datos van en config.local.php
   (mismo formato, solo lo que cambia). Ese fichero NO se sube a git,
   porque lleva contraseñas: ver config.local.ejemplo.php.
   ===================================================================== */

$CONFIG = [
  'bd' => [
    'servidor' => '127.0.0.1',
    'puerto'   => 3306,
    'nombre'   => 'hermagas',
    'usuario'  => 'root',
    'clave'    => '',
  ],
  'depuracion' => true,   // enseñar los errores de PHP en la página
];

if (is_file(__DIR__ . '/config.local.php')) {
  $CONFIG = array_replace_recursive($CONFIG, require __DIR__ . '/config.local.php');
}
