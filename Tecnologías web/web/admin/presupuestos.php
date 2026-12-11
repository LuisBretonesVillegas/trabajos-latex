<?php
/* Página: admin/presupuestos.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/panel.php';   // listados desde la base de datos

$pagina = [
  'titulo'      => 'Presupuestos solicitados | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'presupuestos',
  'seccion'     => 'presupuestos',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <div class="panel__cabecera"><h1>Presupuestos solicitados</h1></div>
        <p class="panel__entrada">14 solicitudes este mes. Listado de consulta: para contestar use «Responder presupuestos».</p>
        <p class="panel__operaciones"><span class="texto-suave">Operaciones:</span> <a class="boton boton--naranja" href="presupuestos-responder.php">Responder presupuestos</a></p>
        <div class="barra-filtros">
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-estado">Estado</label>
            <select class="campo__control" id="filtro-estado" data-filtra="estado"><option value="">Todos los estados</option><option value="pendiente_hermagas">Pendiente de Hermagas</option><option value="pendiente_cliente">Pendiente del cliente</option><option value="aceptado">Aceptado</option><option value="cerrado_sin_acuerdo">Cerrado sin acuerdo</option></select>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-q">Buscar</label>
            <input class="campo__control" id="filtro-q" type="search" maxlength="60" placeholder="Nombre o empresa" data-filtra="q">
          </div>
        </div>
        <h2 class="solo-lectores" id="titulo-listado">Presupuestos</h2>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-listado">
          <table class="tabla" data-tabla-filtrable>
            <thead><tr><th scope="col">N.º</th><th scope="col">Fecha</th><th scope="col">Nombre y empresa</th><th scope="col">Artículos</th><th scope="col">Estado</th></tr></thead>
            <tbody>
<?php foreach (panel_presupuestos() as $p): ?>
              <tr data-estado="<?= e($p['estado']) ?>"><td><strong><?= e($p['numero']) ?></strong></td><td><?= e($p['fecha']) ?></td><td><strong><?= e($p['contacto']) ?></strong><small><?= e($p['empresa']) ?></small></td><td><?= (int) $p['articulos'] ?></td><td><?= etiqueta_estado($p['estado']) ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden>No hay nada con esos filtros.</p>
        <p class="listado__pie"><span>Mostrando <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
