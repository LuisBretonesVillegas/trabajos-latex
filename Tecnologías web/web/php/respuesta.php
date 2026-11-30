<?php
/* =====================================================================
   Hermagas SL · Respuesta del servidor a un formulario
   Cuando el servidor rechaza un formulario, la página se vuelve a
   escribir con lo que el usuario había puesto y con el error de cada
   campo. Para no tener que tocar cada campo de cada formulario, PHP deja
   todo eso en window.RESPUESTA_SERVIDOR y js/validacion.js lo coloca en
   los mismos huecos de error que usa la validación del navegador.

   Avisos después de redirigir («Cuenta creada», «Sesión cerrada»...):
   se guardan en la sesión con avisar() y salen en la página siguiente.
   ===================================================================== */

$RESPUESTA = null;

/* El formulario $formulario (su data-formulario) no se ha aceptado */
function rechazar(string $formulario, array $valores, array $errores, string $aviso = ''): void
{
  global $RESPUESTA;
  /* Las contraseñas no se devuelven nunca */
  foreach ($valores as $nombre => $valor) {
    if (str_contains($nombre, 'password')) unset($valores[$nombre]);
  }
  if ($aviso === '' && $errores) {
    $aviso = count($errores) === 1 ? 'Hay 1 campo por corregir.' : t('Hay {n} campos por corregir.', ['n' => count($errores)]);
  }
  $RESPUESTA = ['formulario' => $formulario, 'valores' => $valores, 'errores' => $errores, 'aviso' => $aviso, 'tipo' => 'error'];
}

/* Aviso para la próxima página que se abra (después de redirigir) */
function avisar(string $texto, string $tipo = 'correcto', string $formulario = ''): void
{
  $_SESSION['aviso'] = ['formulario' => $formulario, 'valores' => [], 'errores' => [], 'aviso' => $texto, 'tipo' => $tipo];
}

/* La escribe el marco, justo antes de los guiones de la página. Si hay
   algo que enseñar, se asegura de que la página cargue js/validacion.js,
   que es quien lo pone en su sitio. */
function script_respuesta(array &$guiones): string
{
  global $RESPUESTA;
  $respuesta = $RESPUESTA;
  if ($respuesta === null && isset($_SESSION['aviso'])) {
    $respuesta = $_SESSION['aviso'];
    unset($_SESSION['aviso']);   // se enseña una sola vez
  }
  if ($respuesta === null) return '';
  if (!in_array('validacion.js', $guiones, true)) $guiones[] = 'validacion.js';
  /* Los mensajes se guardan en español y se traducen aquí, al enseñarlos:
     así salen en el idioma de la página que los enseña (php/idioma.php) */
  $respuesta['aviso'] = t($respuesta['aviso']);
  $respuesta['errores'] = array_map('t', $respuesta['errores']);
  /* JSON_HEX_*: < > & ' " salen como <... y no pueden cerrar el <script> */
  $json = json_encode($respuesta, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
  /* nonce: la política de contenido (php/arranque.php) solo deja ejecutar este guion */
  return '  <script nonce="' . NONCE . "\">window.RESPUESTA_SERVIDOR = $json;</script>\n";
}
