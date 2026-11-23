<?php
/* Marco «sitio» (arriba). Lo incluye php/marcos/abrir.php o cerrar.php.
   Variables: $pagina (ficha de la página) y $base (ruta hasta web/). */

/* El botón de la cuenta cambia según quién ha entrado */
if ($usuario && $usuario['rol'] === 'administrador') {
  [$enlace_cuenta, $texto_cuenta] = ['admin/index.php', 'Panel'];
} elseif ($usuario) {
  [$enlace_cuenta, $texto_cuenta] = ['cliente/index.php', 'Mi área'];
} else {
  [$enlace_cuenta, $texto_cuenta] = ['acceso.php', 'Acceder'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pagina['titulo']) ?></title>
  <meta name="description" content="<?= e($pagina['descripcion']) ?>">
  <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/iconos.css">
  <link rel="stylesheet" href="css/sitio.css">
  <link rel="stylesheet" href="css/paginas.css">
</head>
<body data-pagina="<?= e($pagina['pagina']) ?>">
  <a class="saltar" href="#contenido">Saltar al contenido</a>

  <header class="cabecera">
    <!-- Velo: capa que tapa la página cuando hay un panel lateral abierto.
         Va dentro de la cabecera para quedar por debajo del menú y por encima del resto. -->
    <div class="velo" id="velo" hidden></div>

    <div class="contenedor cabecera__fila">
      <button class="boton-icono cabecera__abrir-menu" id="abrir-menu" type="button" aria-controls="menu-principal" aria-expanded="false" aria-label="Abrir el menú">
        <span class="icono icono-menu" aria-hidden="true"></span>
      </button>

      <a class="logo" href="index.php" aria-label="Hermagas: ir a Inicio">
        <img src="img/marca.svg" alt="" width="45" height="44">
        <span>Hermagas</span>
      </a>

      <!-- Menú principal: en móvil es una capa lateral; en escritorio, una barra de dos niveles -->
      <nav class="menu" id="menu-principal" aria-label="Menú principal">
        <div class="menu__cabecera">
          <span class="antetitulo">Menú</span>
          <button class="boton-icono" id="cerrar-menu" type="button" aria-label="Cerrar el menú">
            <span class="icono icono-cerrar" aria-hidden="true"></span>
          </button>
        </div>
        <ul class="menu__lista">
          <li class="menu__elemento">
            <a class="menu__enlace" href="maquinaria.php" data-pagina="maquinaria">Venta y alquiler de maquinaria</a>
          </li>
          <li class="menu__elemento">
            <div class="menu__fila">
              <a class="menu__enlace" href="servicios.php" data-pagina="servicios">Servicios</a>
              <button class="menu__desplegar" type="button" aria-controls="submenu-servicios" aria-expanded="false" aria-label="Ver los servicios">
                <span class="icono icono-abajo" aria-hidden="true"></span>
              </button>
            </div>
            <ul class="submenu" id="submenu-servicios" hidden>
              <li><a href="servicio-elevacion.php">Elevación con operador</a></li>
              <li><a href="servicio-transporte.php">Transporte de maquinaria</a></li>
              <li><a href="servicio-reparacion.php">Reparación y montaje</a></li>
            </ul>
          </li>
          <li class="menu__elemento">
            <a class="menu__enlace" href="contacto.php" data-pagina="contacto">Quiénes somos y contacto</a>
          </li>
        </ul>
        <div class="menu__extra">
          <a class="boton boton--gris" href="<?= e($enlace_cuenta) ?>"><span class="icono icono-usuario" aria-hidden="true"></span> <?= e($texto_cuenta) ?></a>
          <a class="boton boton--verde-borde" href="https://wa.me/34600000000"><span class="icono icono-mensaje" aria-hidden="true"></span> WhatsApp: 600 00 00 00</a>
        </div>
      </nav>

      <div class="cabecera__acciones">
        <button class="boton-icono" id="abrir-busqueda" type="button" aria-controls="capa-busqueda" aria-expanded="false" aria-label="Buscar en la web">
          <span class="icono icono-buscar" aria-hidden="true"></span>
        </button>
        <a class="boton boton--verde-borde" href="https://wa.me/34600000000" aria-label="Escribir por WhatsApp al 600 00 00 00">
          <span class="icono icono-mensaje" aria-hidden="true"></span>
          <span class="boton__texto">600 00 00 00</span>
        </a>
        <a class="boton boton--gris boton--acceder" href="<?= e($enlace_cuenta) ?>">
          <span class="icono icono-usuario" aria-hidden="true"></span> <?= e($texto_cuenta) ?>
        </a>
        <?php $en_cesta = cesta_cuenta();   // artículos guardados en la sesión (php/cesta.php) ?>
        <a class="boton" href="cesta.php" aria-label="Cesta: <?= $en_cesta ?> <?= $en_cesta === 1 ? 'artículo' : 'artículos' ?>">
          <span class="icono icono-cesta" aria-hidden="true"></span>
          <span class="boton__texto">Cesta (<?= $en_cesta ?>)</span>
        </a>
      </div>
    </div>

    <!-- Capa de búsqueda: se despliega bajo la cabecera -->
    <div class="capa-busqueda" id="capa-busqueda" hidden>
      <div class="contenedor">
        <form action="maquinaria.php" method="get" role="search">
          <label class="solo-lectores" for="buscar">Buscar maquinaria</label>
          <input class="campo__control" id="buscar" name="q" type="search" maxlength="60" placeholder="Buscar maquinaria: plataforma, grúa, manipulador…" required>
          <button class="boton" type="submit">Buscar</button>
        </form>
      </div>
    </div>
  </header>
