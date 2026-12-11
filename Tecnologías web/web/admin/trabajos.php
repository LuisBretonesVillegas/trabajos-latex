<?php
/* Página: admin/trabajos.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/panel.php';   // listados desde la base de datos

$pagina = [
  'titulo'      => 'Trabajos destacados en Inicio | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'trabajos',
  'seccion'     => 'trabajos',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <div class="panel__cabecera"><h1>Trabajos destacados en Inicio</h1></div>
        <p class="panel__entrada">Los trabajos que se enseñan en Inicio. El nombre del cliente solo se publica con su permiso.</p>
        <p class="panel__operaciones"><span class="texto-suave">Operaciones:</span> <a class="boton boton--naranja" href="trabajo-nuevo.php">+ Nuevo trabajo</a> <a class="boton boton--borde" href="trabajos-editar.php">Editar trabajos</a></p>
        <div class="barra-filtros">
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-visible">Mostrar</label>
            <select class="campo__control" id="filtro-visible" data-filtra="visible"><option value="">Todos</option><option value="si">En Inicio</option><option value="no">Ocultos</option></select>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-q">Buscar</label>
            <input class="campo__control" id="filtro-q" type="search" maxlength="60" placeholder="Título o municipio" data-filtra="q">
          </div>
        </div>
        <h2 class="solo-lectores" id="titulo-listado">Trabajos</h2>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-listado">
          <table class="tabla" data-tabla-filtrable>
            <thead><tr><th scope="col">Foto</th><th scope="col">Trabajo</th><th scope="col">Lugar y año</th><th scope="col">Cliente</th><th scope="col">Estado</th></tr></thead>
            <tbody>
<?php foreach (panel_trabajos() as $t): ?>
              <tr data-visible="<?= $t['visible_inicio'] ? 'si' : 'no' ?>"><td><img class="tabla__foto" src="../<?= e($t['fotos'][0] ?? 'img/taller.jpg') ?>" alt="" width="960" height="640" loading="lazy"></td><td><strong><?= e($t['titulo']) ?></strong><small><?= e($t['servicio']) ?></small></td><td><?= e(trim($t['municipio'] . ', ' . $t['anio'], ', ')) ?></td><td><?= $t['autoriza_nombre'] && $t['nombre_cliente'] ? e($t['nombre_cliente']) : 'No se publica' ?></td><td><?= $t['visible_inicio'] ? '<span class="etiqueta etiqueta--verde">En Inicio</span>' : '<span class="etiqueta etiqueta--gris">Oculto</span>' ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden>No hay nada con esos filtros.</p>
        <p class="listado__pie"><span>Mostrando <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
