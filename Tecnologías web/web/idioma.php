<?php
/* =====================================================================
   Hermagas SL · Cambiar el idioma
   Es la página a la que lleva el selector ES/EN de la cabecera:
       idioma.php?idioma=en&volver=/hermagas/maquinaria.php
   Guarda el idioma (php/idioma.php) y vuelve a la página de la que venía,
   que ahora se ve en el idioma elegido. No enseña nada.
   ===================================================================== */

require __DIR__ . '/php/arranque.php';

$elegido = is_string($_GET['idioma'] ?? null) ? $_GET['idioma'] : '';
if (isset(IDIOMAS[$elegido])) guardar_idioma($elegido);

/* Solo se vuelve a una página de nuestra web (ver direccion_vuelta()).
   Se quita un ?idioma= que trajera la dirección, que mandaría sobre lo elegido. */
$volver = direccion_vuelta('index.php');
$volver = preg_replace('/([?&])idioma=[a-z]{2}(&|$)/', '$1', $volver);
redirigir(rtrim($volver, '?&'));
