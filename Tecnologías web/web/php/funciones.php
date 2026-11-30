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

/* Manda al navegador a otra página y termina */
function redirigir(string $direccion): void
{
  header('Location: ' . $direccion);
  exit;
}
