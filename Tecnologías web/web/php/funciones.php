<?php
/* =====================================================================
   Hermagas SL · Funciones de ayuda para las páginas
   ===================================================================== */

/* Escapa un texto antes de meterlo en el HTML. Hay que usarla SIEMPRE que
   se escriba algo que venga de la base de datos o del usuario:
       <h1><?= e($maquina['nombre']) ?></h1>
   Convierte < > " ' & en su forma segura, así que si alguien escribe
   <script> en un formulario se ve como texto y no se ejecuta (XSS). */
function e($texto): string
{
  return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* 1349.15 -> «1.349,15 €»; los importes redondos van sin decimales
   (58685 -> «58.685 €»), como en el resto de la web.
   En inglés, con el formato inglés: «€1,349.15» (php/idioma.php). */
function euros($importe): string
{
  $importe = (float) $importe;
  $decimales = fmod($importe, 1.0) == 0.0 ? 0 : 2;
  if (idioma() === 'en') return '€' . number_format($importe, $decimales, '.', ',');
  return number_format($importe, $decimales, ',', '.') . ' €';
}

/* «2026-11-05 09:15:00» -> «05/11/2026» */
function fecha($valor): string
{
  return $valor ? date('d/m/Y', strtotime((string) $valor)) : '';
}

/* Número de presupuesto o pedido con cuatro cifras: 8 -> «0008» */
function numero($id): string
{
  return str_pad((string) $id, 4, '0', STR_PAD_LEFT);
}

/* Lee un campo enviado por un formulario (POST), sin espacios a los lados.
   Solo se acepta texto: «campo[]=...» llega como lista y se trata como vacío
   (antes daba un aviso de PHP que enseñaba rutas del servidor). */
function campo(string $nombre): string
{
  $valor = $_POST[$nombre] ?? '';
  return is_string($valor) ? trim($valor) : '';
}

/* Lo mismo que campo(), para un dato de la dirección (?volver=...).
   Las páginas de acceso escribían $_GET['volver'] tal cual: con
   «?volver[]=x» llegaba una lista y PHP daba un aviso con la ruta del
   servidor (tercera revisión de seguridad del 30/11/2026). */
function parametro(string $nombre): string
{
  $valor = $_GET[$nombre] ?? '';
  return is_string($valor) ? $valor : '';
}

/* «http://localhost» o «https://hermagas.ct.ws»: el principio de las
   direcciones completas (las piden los buscadores en hreflang).
   El nombre del servidor lo manda el navegador (cabecera Host) y se puede
   falsear; antes se escribía tal cual en la página. Ahora solo se acepta
   si es uno de los nuestros ($CONFIG['dominios']); si no, el primero. */
function origen(): string
{
  global $CONFIG;
  $host = $_SERVER['HTTP_HOST'] ?? '';
  if (!in_array($host, $CONFIG['dominios'], true)) $host = $CONFIG['dominios'][0];
  return (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $host;
}

/* Manda al navegador a otra página y termina */
function redirigir(string $direccion): void
{
  header('Location: ' . $direccion);
  exit;
}
