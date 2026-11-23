<?php
/* =====================================================================
   Hermagas SL · Abre el marco de la página
   Cada página define $pagina (título, descripción, marco...) y $base, y
   luego incluye este fichero, que escribe todo lo que va ANTES de su
   contenido: <head>, cabecera, menú... Al final, la página incluye
   cerrar.php, que escribe lo que va DESPUÉS: pie, capas y guiones.
   Es lo que antes hacía herramientas/montar.js, pero en el servidor.
   ===================================================================== */

const MARCOS = ['sitio', 'suelta', 'panel-admin', 'panel-cliente'];

if (!in_array($pagina['marco'], MARCOS, true)) {
  throw new RuntimeException('Marco desconocido: ' . $pagina['marco']);
}
/* Los paneles solo los ve quien tiene el rol: si no, a la página de acceso */
if ($pagina['marco'] === 'panel-admin') {
  $usuario = requerir_rol('administrador', $base . 'admin/acceso.php');
} elseif ($pagina['marco'] === 'panel-cliente') {
  $usuario = requerir_rol('cliente', $base . 'acceso.php');
} else {
  $usuario = usuario();
}

require __DIR__ . '/' . $pagina['marco'] . '-arriba.php';
