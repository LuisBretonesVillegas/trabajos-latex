<?php
/* =====================================================================
   Hermagas SL · Cerrar sesión
   Lo llama el botón «Cerrar sesión» de los paneles. Lleva el token de la
   sesión en la dirección: así otra web no puede cerrar la sesión de nadie
   poniendo un enlace a esta página.
   ===================================================================== */

require __DIR__ . '/php/arranque.php';

$u = usuario();
if ($u && hash_equals($_SESSION['token'], (string) ($_GET['token'] ?? ''))) {
  $acceso = $u['rol'] === 'administrador' ? 'admin/acceso.php' : 'acceso.php';
  cerrar_sesion();
  avisar('Ha cerrado la sesión.');
  redirigir($acceso);
}
redirigir('index.php');
