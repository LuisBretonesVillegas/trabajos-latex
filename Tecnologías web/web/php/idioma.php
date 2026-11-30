<?php
/* =====================================================================
   Hermagas SL · Idioma de la web (español e inglés)

   Cómo funciona, en tres piezas:
   1. idioma() dice en qué idioma va la página: 'es' o 'en'.
      Lo elige el usuario con el selector ES/EN de la cabecera, que pasa
      por idioma.php y lo guarda en la sesión y en una cookie.
   2. t('Texto en español') devuelve el texto en el idioma de la página.
      La «clave» es el propio texto en español, como hace gettext: si no
      hay traducción, sale en español y la página no se rompe.
      Las traducciones están en php/idiomas/en.php.
   3. Los datos de la base de datos (nombres y descripciones de máquinas,
      servicios y trabajos) no pasan por t(): las consultas de
      php/catalogo.php ya los piden en el idioma de la página.

   El panel del Administrador va siempre en español: lo usa el personal
   de Hermagas (decisión del grupo, 30/11/2026).
   ===================================================================== */

const IDIOMAS = ['es' => 'Español', 'en' => 'English'];

/* Idioma de esta página. Por orden:
   - ?idioma=en en la dirección: solo para esta petición (no se guarda).
     Sirve para enlazar la versión inglesa y para los buscadores.
   - Las páginas de admin/: siempre en español.
   - Lo que eligió el usuario (sesión, o la cookie si la sesión es nueva).
   - Si no ha elegido nada: español. */
function idioma(): string
{
  static $idioma = null;
  if ($idioma !== null) return $idioma;

  $pedido = $_GET['idioma'] ?? null;
  if (is_string($pedido) && isset(IDIOMAS[$pedido])) {
    $idioma = $pedido;
  } elseif (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/')) {
    $idioma = 'es';
  } else {
    $guardado = $_SESSION['idioma'] ?? $_COOKIE['idioma'] ?? 'es';
    $idioma = is_string($guardado) && isset(IDIOMAS[$guardado]) ? $guardado : 'es';
  }
  return $idioma;
}

/* Guarda el idioma elegido: en la sesión, en una cookie de un año (para la
   próxima visita) y, si ha entrado un usuario, en su cuenta. */
function guardar_idioma(string $idioma): void
{
  if (!isset(IDIOMAS[$idioma])) return;
  $_SESSION['idioma'] = $idioma;
  setcookie('idioma', $idioma, [
    'expires'  => time() + 365 * 24 * 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
  ]);
  $u = usuario();
  if ($u) ejecutar('UPDATE usuarios SET idioma = ? WHERE id = ?', [$idioma, $u['id']]);
}

/* Diccionario del idioma de la página: ['texto en español' => 'traducción'].
   Se lee una sola vez por petición. En español no hace falta: está vacío. */
function diccionario(): array
{
  static $diccionarios = [];
  $idioma = idioma();
  if ($idioma === 'es') return [];
  if (!isset($diccionarios[$idioma])) {
    $diccionarios[$idioma] = require RAIZ . '/php/idiomas/' . $idioma . '.php';
  }
  return $diccionarios[$idioma];
}

/* Traduce un texto fijo de la web. Los huecos {nombre} se rellenan con $datos:
       t('Cesta ({n})', ['n' => 3])  ->  «Cesta (3)» o «Basket (3)»
   Devuelve el texto tal cual, SIN escapar: solo vale para nuestros propios
   textos. Un dato que venga del usuario o de la base de datos se escapa con
   e() antes de meterlo en $datos. */
function t(string $texto, array $datos = []): string
{
  $traduccion = diccionario()[$texto] ?? $texto;
  if (!$datos) return $traduccion;
  $huecos = [];
  foreach ($datos as $nombre => $valor) $huecos['{' . $nombre . '}'] = (string) $valor;
  return strtr($traduccion, $huecos);
}

/* Dirección de esta misma página en otro idioma, para el selector y para
   las etiquetas hreflang. Pasa por idioma.php, que guarda la elección. */
function enlace_idioma(string $idioma, string $base): string
{
  return $base . 'idioma.php?idioma=' . $idioma . '&volver=' . rawurlencode($_SERVER['REQUEST_URI'] ?? '/');
}

/* Selector ES/EN: un enlace al otro idioma. Lleva el nombre del idioma en
   ese idioma (lang) para que el lector de pantalla lo pronuncie bien. */
function selector_idioma(string $base, string $clase = ''): string
{
  $otro = idioma() === 'es' ? 'en' : 'es';
  $titulo = $otro === 'en' ? 'Read this page in English' : 'Ver esta página en español';
  return '<a class="selector-idioma ' . e($clase) . '" href="' . e(enlace_idioma($otro, $base)) . '"'
       . ' hreflang="' . $otro . '" lang="' . $otro . '" title="' . e($titulo) . '">'
       . '<span class="solo-lectores">' . e($titulo) . ': </span>' . strtoupper($otro) . '</a>';
}
