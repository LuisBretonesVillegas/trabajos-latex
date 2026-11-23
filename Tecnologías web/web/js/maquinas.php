<?php
/* =====================================================================
   Hermagas SL · Lista de máquinas para el JavaScript
   Aunque está en js/, es PHP: escribe un fichero JavaScript con la lista
   MAQUINAS sacada de la base de datos, en el idioma de la página. Las
   páginas lo cargan como un guion más, detrás de datos.js:
       'guiones' => ['datos.js', 'maquinas.php', 'sitio.js', 'catalogo.js']
   Con la lista ya en el navegador, el catálogo filtra y ordena sin volver
   a preguntar a la base de datos (lo pide el SP7).
   Al público solo le llegan las máquinas publicadas; al administrador,
   todas (las necesita en los desplegables del panel).
   ===================================================================== */

require dirname(__DIR__) . '/php/arranque.php';
require RAIZ . '/php/catalogo.php';

header('Content-Type: text/javascript; charset=utf-8');
header('Cache-Control: no-store');   // que no se quede una lista vieja guardada

$u = usuario();
$lista = maquinas(idioma(), $u && $u['rol'] === 'administrador');

/* JSON_HEX_TAG: un «</script>» dentro de un texto no puede romper la página */
echo "'use strict';\n";
echo '/* Generado por js/maquinas.php a partir de la base de datos. */' . "\n";
echo 'const MAQUINAS = ' . json_encode($lista, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . ";\n";
