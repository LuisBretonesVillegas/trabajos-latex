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
  /* Enseñar los errores de PHP en la página: solo si se abre desde el propio
     ordenador (XAMPP). Antes estaba siempre encendido y, si en el hosting
     faltaba config.local.php, los errores enseñaban rutas y consultas a
     cualquiera (revisión de seguridad del 30/11/2026). */
  'depuracion' => in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true),
  /* Nombres con los que se abre la web (php/funciones.php, origen()).
     Uno distinto en la cabecera Host no se escribe en la página. */
  'dominios' => ['localhost', '127.0.0.1', '[::1]', 'hermagas.ct.ws', 'www.hermagas.ct.ws'],
  /* Clave secreta de la pasarela de pago simulada (php/compra.php): con
     ella se firma la respuesta del «banco». Esta es solo para el ordenador
     de desarrollo; en el hosting se pone otra en config.local.php. */
  'pasarela_clave' => 'clave-de-pruebas-solo-para-xampp',
];

if (is_file(__DIR__ . '/config.local.php')) {
  $CONFIG = array_replace_recursive($CONFIG, require __DIR__ . '/config.local.php');
}
