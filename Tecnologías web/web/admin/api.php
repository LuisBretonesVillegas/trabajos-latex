<?php
/* =====================================================================
   Hermagas SL : Datos del panel en JSON (AJAX)
   Los formularios «Editar...» del panel no traen escritos los datos de
   todos los registros: cuando se elige uno en la lista, js/panel.js se lo
   pide a esta página con fetch() (AJAX) y recibe un JSON:

       GET admin/api.php?coleccion=clientes        -> [{id, etiqueta}, ...]
       GET admin/api.php?coleccion=clientes&id=3   -> {id: 3, razon_social: ..., ...}

   Solo responde al Administrador que ha entrado. No cambia nada: para
   guardar se envía el formulario a su página, como siempre.
   ===================================================================== */

require __DIR__ . '/../php/arranque.php';
require RAIZ . '/php/panel.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');   // datos privados: que el navegador no los guarde

/* Responde con un JSON y termina */
function responder_json(int $codigo, $datos): void
{
  http_response_code($codigo);
  echo json_encode($datos, JSON_UNESCAPED_UNICODE);
  exit;
}

$u = usuario();
if (!$u || $u['rol'] !== 'administrador') responder_json(403, ['error' => 'Entre como administrador.']);

/* Qué colecciones se pueden pedir y qué campos forman el texto de la lista */
const ETIQUETAS = [
  'maquinas'     => ['nombre', 'anio'],
  'servicios'    => ['nombre'],
  'trabajos'     => ['titulo'],
  'clientes'     => ['razon_social', 'contacto'],
  'presupuestos' => ['numero', 'contacto', 'estado_texto'],
  'pedidos'      => ['numero', 'contacto', 'importe'],
  'alquileres'   => ['numero', 'cliente', 'maquina'],
];

$coleccion = parametro('coleccion');
if (!isset(ETIQUETAS[$coleccion])) responder_json(400, ['error' => 'Colección desconocida.']);

$id = parametro('id');
if ($id !== '') {
  if (!ctype_digit($id)) responder_json(400, ['error' => 'Número no válido.']);
  $registro = panel_registro($coleccion, (int) $id);
  if ($registro === null) responder_json(404, ['error' => 'No existe.']);
  responder_json(200, $registro);
}

/* Lista para el desplegable: solo el número y el texto que se ve */
$lista = array_map(fn ($r) => [
  'id'       => $r['id'],
  'etiqueta' => implode(', ', array_map(fn ($campo) => (string) $r[$campo], ETIQUETAS[$coleccion])),
], panel_registros($coleccion));
responder_json(200, $lista);
