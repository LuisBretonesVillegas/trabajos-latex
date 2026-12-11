<?php
require_once RAIZ . '/php/panel.php';
$contadores = panel_contadores();   // números del menú lateral (pendientes y por preparar)
/* Marco «panel-admin» (arriba). Lo incluye php/marcos/abrir.php o cerrar.php.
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
<body data-area="admin" data-pagina="<?= e($pagina['pagina']) ?>" data-seccion="<?= e($pagina['seccion']) ?>">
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
    <span class="barra__titulo">Panel de administración</span>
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
          <button class="lateral__rotulo" type="button" data-desplegar aria-expanded="true" aria-controls="grupo-contenido">
            Contenido de la web <span class="icono icono-abajo" aria-hidden="true"></span>
          </button>
        </h2>
        <ul id="grupo-contenido">
          <li>
            <div class="lateral__fila">
              <a class="lateral__enlace" href="catalogo.php" data-seccion="catalogo"><span class="icono icono-caja" aria-hidden="true"></span> Catálogo
              </a>
              <button class="lateral__desplegar" type="button" data-desplegar aria-expanded="true" aria-controls="sub-catalogo" aria-label="Opciones de Catálogo">
                <span class="icono icono-abajo" aria-hidden="true"></span>
              </button>
            </div>
            <ul class="lateral__subopciones" id="sub-catalogo">
              <li><a href="catalogo.php" data-pagina="catalogo">Ver máquinas y servicios</a></li>
              <li><a class="lateral__accion" href="maquina-nueva.php" data-pagina="maquina-nueva">+ Nueva máquina</a></li>
              <li><a class="lateral__accion" href="maquinas-editar.php" data-pagina="maquinas-editar">Editar o eliminar máquinas</a></li>
              <li><a class="lateral__accion" href="servicio-nuevo.php" data-pagina="servicio-nuevo">+ Nuevo servicio</a></li>
              <li><a class="lateral__accion" href="servicios-editar.php" data-pagina="servicios-editar">Editar o eliminar servicios</a></li>
            </ul>
          </li>
          <li>
            <div class="lateral__fila">
              <a class="lateral__enlace" href="trabajos.php" data-seccion="trabajos"><span class="icono icono-imagen" aria-hidden="true"></span> Trabajos destacados
              </a>
              <button class="lateral__desplegar" type="button" data-desplegar aria-expanded="true" aria-controls="sub-trabajos" aria-label="Opciones de Trabajos destacados">
                <span class="icono icono-abajo" aria-hidden="true"></span>
              </button>
            </div>
            <ul class="lateral__subopciones" id="sub-trabajos">
              <li><a href="trabajos.php" data-pagina="trabajos">Ver trabajos en Inicio</a></li>
              <li><a class="lateral__accion" href="trabajo-nuevo.php" data-pagina="trabajo-nuevo">+ Nuevo trabajo</a></li>
              <li><a class="lateral__accion" href="trabajos-editar.php" data-pagina="trabajos-editar">Editar o eliminar trabajos</a></li>
            </ul>
          </li>
        </ul>
      </section>

      <section class="lateral__grupo">
        <h2>
          <button class="lateral__rotulo" type="button" data-desplegar aria-expanded="true" aria-controls="grupo-ventas">
            Clientes y ventas <span class="icono icono-abajo" aria-hidden="true"></span>
          </button>
        </h2>
        <ul id="grupo-ventas">
          <li>
            <div class="lateral__fila">
              <a class="lateral__enlace" href="presupuestos.php" data-seccion="presupuestos"><span class="icono icono-documento" aria-hidden="true"></span> Presupuestos solicitados
                <?php if ($contadores['presupuestos_pendientes']): ?><span class="lateral__contador"><?= $contadores['presupuestos_pendientes'] ?><span class="solo-lectores"> pendientes</span></span><?php endif; ?>
              </a>
              <button class="lateral__desplegar" type="button" data-desplegar aria-expanded="true" aria-controls="sub-presupuestos" aria-label="Opciones de Presupuestos solicitados">
                <span class="icono icono-abajo" aria-hidden="true"></span>
              </button>
            </div>
            <ul class="lateral__subopciones" id="sub-presupuestos">
              <li><a href="presupuestos.php?estado=pendiente_hermagas" data-pagina="presupuestos">Pendientes de Hermagas</a></li>
              <li><a href="presupuestos.php" data-pagina="presupuestos">Todos los presupuestos</a></li>
              <li><a class="lateral__accion" href="presupuestos-responder.php" data-pagina="presupuestos-responder">Responder, cerrar o eliminar</a></li>
            </ul>
          </li>
          <li>
            <div class="lateral__fila">
              <a class="lateral__enlace" href="pedidos.php" data-seccion="pedidos"><span class="icono icono-camion" aria-hidden="true"></span> Seguimiento de pedidos
                <?php if ($contadores['pedidos_por_preparar']): ?><span class="lateral__contador"><?= $contadores['pedidos_por_preparar'] ?><span class="solo-lectores"> por preparar</span></span><?php endif; ?>
              </a>
              <button class="lateral__desplegar" type="button" data-desplegar aria-expanded="true" aria-controls="sub-pedidos" aria-label="Opciones de Seguimiento de pedidos">
                <span class="icono icono-abajo" aria-hidden="true"></span>
              </button>
            </div>
            <ul class="lateral__subopciones" id="sub-pedidos">
              <li><a href="pedidos.php?estado=pagado" data-pagina="pedidos">Por preparar</a></li>
              <li><a href="pedidos.php" data-pagina="pedidos">Todos los pedidos</a></li>
              <li><a class="lateral__accion" href="pedidos-estado.php" data-pagina="pedidos-estado">Cambiar estado de pedidos</a></li>
            </ul>
          </li>
        </ul>
      </section>

      <section class="lateral__grupo">
        <h2>
          <button class="lateral__rotulo" type="button" data-desplegar aria-expanded="true" aria-controls="grupo-clientes">
            Clientes <span class="icono icono-abajo" aria-hidden="true"></span>
          </button>
        </h2>
        <ul id="grupo-clientes">
          <li>
            <div class="lateral__fila">
              <a class="lateral__enlace" href="clientes.php" data-seccion="clientes"><span class="icono icono-usuarios" aria-hidden="true"></span> Clientes registrados
              </a>
              <button class="lateral__desplegar" type="button" data-desplegar aria-expanded="true" aria-controls="sub-clientes" aria-label="Opciones de Clientes registrados">
                <span class="icono icono-abajo" aria-hidden="true"></span>
              </button>
            </div>
            <ul class="lateral__subopciones" id="sub-clientes">
              <li><a href="clientes.php" data-pagina="clientes">Ver clientes</a></li>
              <li><a class="lateral__accion" href="cliente-nuevo.php" data-pagina="cliente-nuevo">+ Nuevo cliente</a></li>
              <li><a class="lateral__accion" href="clientes-editar.php" data-pagina="clientes-editar">Editar o eliminar clientes</a></li>
            </ul>
          </li>
          <li>
            <div class="lateral__fila">
              <a class="lateral__enlace" href="alquileres.php" data-seccion="alquileres"><span class="icono icono-calendario" aria-hidden="true"></span> Alquileres de clientes
              </a>
              <button class="lateral__desplegar" type="button" data-desplegar aria-expanded="true" aria-controls="sub-alquileres" aria-label="Opciones de Alquileres de clientes">
                <span class="icono icono-abajo" aria-hidden="true"></span>
              </button>
            </div>
            <ul class="lateral__subopciones" id="sub-alquileres">
              <li><a href="alquileres.php" data-pagina="alquileres">Ver alquileres</a></li>
              <li><a class="lateral__accion" href="alquiler-nuevo.php" data-pagina="alquiler-nuevo">+ Nuevo alquiler</a></li>
              <li><a class="lateral__accion" href="alquileres-editar.php" data-pagina="alquileres-editar">Editar o eliminar alquileres</a></li>
            </ul>
          </li>
        </ul>
      </section>
      <p class="lateral__ayuda"><strong>¿Dudas con el panel?</strong> Cada formulario explica sus campos. No hace falta saber programar.</p>
    </nav>
