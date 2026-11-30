<?php
/* Marco «suelta» (arriba). Lo incluye php/marcos/abrir.php o cerrar.php.
   Variables: $pagina (ficha de la página) y $base (ruta hasta web/). */
?>
<!DOCTYPE html>
<html lang="<?= idioma() ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pagina['titulo']) ?></title>
  <meta name="description" content="<?= e($pagina['descripcion']) ?>">
  <link rel="icon" href="<?= $base ?>img/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap">
  <link rel="stylesheet" href="<?= $base ?>css/base.css">
  <link rel="stylesheet" href="<?= $base ?>css/iconos.css">
  <link rel="stylesheet" href="<?= $base ?>css/sitio.css">
  <link rel="stylesheet" href="<?= $base ?>css/paginas.css">
</head>
<body data-pagina="<?= e($pagina['pagina']) ?>">
<?php if (!str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/')):   // el acceso del Administrador va solo en español ?>
  <!-- Selector de idioma (php/idioma.php), arriba a la derecha -->
  <div class="suelta__idioma"><?= selector_idioma($base, 'boton-icono') ?></div>
<?php endif; ?>
