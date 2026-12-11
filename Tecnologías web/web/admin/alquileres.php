<?php
/* Página: admin/alquileres.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/panel.php';   // listados desde la base de datos

$pagina = [
  'titulo'      => 'Alquileres de clientes | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'alquileres',
  'seccion'     => 'alquileres',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <div class="panel__cabecera"><h1>Alquileres de clientes</h1></div>
        <p class="panel__entrada">Alquileres registrados, que cada cliente ve en su área. Listado de consulta.</p>
        <p class="panel__operaciones"><span class="texto-suave">Operaciones:</span> <a class="boton boton--naranja" href="alquiler-nuevo.php">+ Nuevo alquiler</a> <a class="boton boton--borde" href="alquileres-editar.php">Editar alquileres</a></p>
        <div class="barra-filtros">
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-estado">Estado</label>
            <select class="campo__control" id="filtro-estado" data-filtra="estado"><option value="">Todos los estados</option><option value="reservado">Reservado</option><option value="en_curso">En curso</option><option value="finalizado">Finalizado</option></select>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-q">Buscar</label>
            <input class="campo__control" id="filtro-q" type="search" maxlength="60" placeholder="Cliente o máquina" data-filtra="q">
          </div>
        </div>
        <h2 class="solo-lectores" id="titulo-listado">Alquileres</h2>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-listado">
          <table class="tabla" data-tabla-filtrable>
            <thead><tr><th scope="col">N.º</th><th scope="col">Cliente</th><th scope="col">Máquina</th><th scope="col">Fechas</th><th scope="col">Obra</th><th scope="col">Estado</th></tr></thead>
            <tbody>
<?php foreach (panel_alquileres() as $a): ?>
              <tr data-estado="<?= e($a['estado']) ?>"><td><strong><?= e($a['numero']) ?></strong></td><td><strong><?= e($a['cliente']) ?></strong><small>Pedido <?= e($a['pedido']) ?></small></td><td><?= e($a['maquina']) ?></td><td><?= e($a['periodo']) ?></td><td><?= e($a['municipio_obra']) ?></td><td><?= etiqueta_estado($a['estado']) ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden>No hay nada con esos filtros.</p>
        <p class="listado__pie"><span>Mostrando <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
