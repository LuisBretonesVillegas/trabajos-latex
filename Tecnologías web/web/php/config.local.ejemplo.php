<?php
/* Ejemplo de config.local.php para el hosting. Copiar este fichero como
   config.local.php en la misma carpeta y poner los datos de la base de
   datos que da el hosting. config.local.php no se sube a git. */
return [
  'bd' => [
    'servidor' => 'sqlXXX.hosting.example',
    'nombre'   => 'nombre_de_la_base',
    'usuario'  => 'usuario_del_hosting',
    'clave'    => 'contraseña_del_hosting',
  ],
  'depuracion' => false,
];
