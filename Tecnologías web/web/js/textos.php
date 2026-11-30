<?php
/* =====================================================================
   Hermagas SL · Textos para el JavaScript
   Aunque está en js/, es PHP (como maquinas.php): escribe un fichero
   JavaScript con el idioma de la página y las traducciones que usan los
   guiones (mensajes de los formularios, filtros del catálogo, precios...).
   Los marcos lo cargan SIEMPRE el primero, antes que los demás guiones.

   En JavaScript se usa igual que en PHP:
       t('Elija una fecha.')                     -> «Choose a date.» en inglés
       t('Página {n}', { n: 3 })                 -> «Page 3»
   Las traducciones del JavaScript están en php/idiomas/en-js.php; las del
   resto de la web, en php/idiomas/en.php.
   ===================================================================== */

require dirname(__DIR__) . '/php/arranque.php';

header('Content-Type: text/javascript; charset=utf-8');
header('Cache-Control: no-store');   // cambia con el idioma elegido

$idioma = idioma();
$textos = $idioma === 'es' ? [] : require RAIZ . '/php/idiomas/' . $idioma . '-js.php';

/* JSON_HEX_TAG: un «</script>» dentro de un texto no puede romper la página */
$opciones = JSON_HEX_TAG | JSON_UNESCAPED_UNICODE;
echo "'use strict';\n";
echo '/* Generado por js/textos.php. */' . "\n";
echo 'const IDIOMA = ' . json_encode($idioma) . ";\n";
echo 'const TEXTOS = ' . json_encode((object) $textos, $opciones) . ";\n";
?>

/* Traduce un texto fijo de la web; los huecos {nombre} se rellenan con datos.
   Si no hay traducción, devuelve el texto en español. */
function t(texto, datos = {}) {
  const traduccion = TEXTOS[texto] ?? texto;
  return traduccion.replace(/\{(\w+)\}/g, (hueco, nombre) => (nombre in datos ? String(datos[nombre]) : hueco));
}

/* Formato de números, monedas y fechas del idioma de la página */
const LOCALE = IDIOMA === 'en' ? 'en-IE' : 'es-ES';
