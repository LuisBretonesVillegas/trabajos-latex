<?php
/* Marco «panel-cliente» (arriba). Lo incluye php/marcos/abrir.php o cerrar.php.
   Variables: $pagina (ficha de la página) y $base (ruta hasta web/). */
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pagina['titulo']) ?></title>
  <!-- Zona privada: los buscadores no deben indexarla -->
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" href="<?= $base ?>img/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap">
  <link rel="stylesheet" href="<?= $base ?>css/base.css">
  <link rel="stylesheet" href="<?= $base ?>css/iconos.css">
  <!-- Los paneles reutilizan los formularios, las notas y las cajas del sitio público -->
  <link rel="stylesheet" href="<?= $base ?>css/sitio.css">
  <link rel="stylesheet" href="<?= $base ?>css/paginas.css">
  <link rel="stylesheet" href="<?= $base ?>css/panel.css">
</head>
<body data-area="cliente" data-pagina="<?= e($pagina['pagina']) ?>" data-seccion="<?= e($pagina['seccion']) ?>">
  <a class="saltar" href="#contenido">Saltar al contenido</a>

  <!-- Barra superior -->
  <header class="barra">
    <button class="barra__abrir" id="abrir-lateral" type="button" aria-controls="menu-lateral" aria-expanded="false" aria-label="Abrir el menú">
      <span class="icono icono-menu" aria-hidden="true"></span>
    </button>
    <a class="barra__logo" href="index.php" aria-label="Hermagas: ir al panel">
      <img src="<?= $base ?>img/marca.svg" alt="" width="45" height="44">
      <span>Hermagas</span>
    </a>
    <span class="barra__titulo">Mi área de cliente</span>
    <div class="barra__derecha">
      <a class="barra__enlace" href="<?= $base ?>index.php">Ver la web <span class="icono icono-externo" aria-hidden="true"></span></a>
      <div class="barra__usuario">
        <span class="barra__inicial" aria-hidden="true"><?= e(mb_substr($usuario['nombre'], 0, 1)) ?></span>
        <span><?= e($usuario['nombre']) ?> <small><?= e($usuario['login']) ?></small></span>
      </div>
      <a class="boton barra__salir" href="<?= $base ?>salir.php?token=<?= e($_SESSION['token']) ?>"><span class="icono icono-salir" aria-hidden="true"></span> Cerrar sesión</a>
    </div>
  </header>

  <div class="velo" id="velo" hidden></div>

  <div class="panel">

    <!-- Menú lateral de tres niveles: grupo > sección > subopciones.
         Las subopciones recogen TODO lo que se puede hacer en cada sección (ver, dar de alta,
         editar...): las acciones no van en cada fila de los listados, sino aquí.
         Los botones con data-desplegar abren y recogen la lista de su aria-controls (js/panel.js). -->
    <nav class="lateral" id="menu-lateral" aria-label="Menú del panel">
      <div class="lateral__fila">
        <a class="lateral__enlace" href="index.php" data-pagina="panel" data-seccion="panel"><span class="icono icono-panel" aria-hidden="true"></span> Panel</a>
      </div>

      <section class="lateral__grupo">
        <h2>
          <button class="lateral__rotulo" type="button" data-desplegar aria-expanded="true" aria-controls="grupo-area">
            Mi área <span class="icono icono-abajo" aria-hidden="true"></span>
          </button>
        </h2>
        <ul id="grupo-area">
          <li>
            <div class="lateral__fila">
              <a class="lateral__enlace" href="presupuestos.php" data-seccion="presupuestos"><span class="icono icono-documento" aria-hidden="true"></span> Mis presupuestos
                <span class="lateral__contador">1<span class="solo-lectores"> por responder</span></span>
              </a>
              <button class="lateral__desplegar" type="button" data-desplegar aria-expanded="true" aria-controls="sub-presupuestos" aria-label="Opciones de Mis presupuestos">
                <span class="icono icono-abajo" aria-hidden="true"></span>
              </button>
            </div>
            <ul class="lateral__subopciones" id="sub-presupuestos">
              <li><a href="presupuestos.php?estado=pendiente_cliente" data-pagina="presupuestos">Por responder</a></li>
              <li><a href="presupuestos.php" data-pagina="presupuestos">Todos</a></li>
            </ul>
          </li>
          <li>
            <div class="lateral__fila">
              <a class="lateral__enlace" href="pedidos.php" data-seccion="pedidos"><span class="icono icono-camion" aria-hidden="true"></span> Mis pedidos y alquileres
                <span class="lateral__contador">1<span class="solo-lectores"> en curso</span></span>
              </a>
              <button class="lateral__desplegar" type="button" data-desplegar aria-expanded="true" aria-controls="sub-pedidos" aria-label="Opciones de Mis pedidos y alquileres">
                <span class="icono icono-abajo" aria-hidden="true"></span>
              </button>
            </div>
            <ul class="lateral__subopciones" id="sub-pedidos">
              <li><a href="pedidos.php?situacion=en_curso" data-pagina="pedidos">En curso</a></li>
              <li><a href="pedidos.php?situacion=finalizado" data-pagina="pedidos">Finalizados</a></li>
            </ul>
          </li>
        </ul>
      </section>

      <section class="lateral__grupo">
        <h2>
          <button class="lateral__rotulo" type="button" data-desplegar aria-expanded="true" aria-controls="grupo-cuenta">
            Cuenta <span class="icono icono-abajo" aria-hidden="true"></span>
          </button>
        </h2>
        <ul id="grupo-cuenta">
          <li>
            <div class="lateral__fila">
              <a class="lateral__enlace" href="cuenta.php" data-seccion="cuenta"><span class="icono icono-usuarios" aria-hidden="true"></span> Mi cuenta
              </a>
              <button class="lateral__desplegar" type="button" data-desplegar aria-expanded="true" aria-controls="sub-cuenta" aria-label="Opciones de Mi cuenta">
                <span class="icono icono-abajo" aria-hidden="true"></span>
              </button>
            </div>
            <ul class="lateral__subopciones" id="sub-cuenta">
              <li><a class="lateral__accion" href="cuenta.php" data-pagina="cuenta">Datos y contraseña</a></li>
            </ul>
          </li>
        </ul>
      </section>
      <p class="lateral__ayuda"><strong>¿Dudas con su pedido?</strong> Llámenos o escríbanos por WhatsApp al 600 00 00 00.</p>
    </nav>
