<?php
/* Página: cliente/presupuestos.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/cliente.php';
$presupuestos = presupuestos_cliente(requerir_rol('cliente', '../acceso.php')['id']);

$pagina = [
  'titulo'      => t('Mis presupuestos | Hermagas SL'),
  'descripcion' => '',
  'marco'       => 'panel-cliente',
  'pagina'      => 'presupuestos',
  'seccion'     => 'presupuestos',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <div class="panel__cabecera"><h1><?= t('Mis presupuestos') ?></h1></div>
        <p class="panel__entrada"><?= t('Sus solicitudes de presupuesto y en qué punto está cada una. Pulse en una para verla.') ?></p>
        <div class="barra-filtros">
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-estado"><?= t('Estado') ?></label>
            <select class="campo__control" id="filtro-estado" data-filtra="estado"><option value=""><?= t('Todos') ?></option><option value="pendiente_hermagas"><?= t('Pendiente de Hermagas') ?></option><option value="pendiente_cliente"><?= t('Pendiente de su respuesta') ?></option><option value="aceptado"><?= t('Aceptado') ?></option><option value="cerrado_sin_acuerdo"><?= t('Cerrado sin acuerdo') ?></option></select>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-q"><?= t('Buscar') ?></label>
            <input class="campo__control" id="filtro-q" type="search" maxlength="60" placeholder="<?= t('Artículo o número') ?>" data-filtra="q">
          </div>
        </div>
        <h2 class="solo-lectores" id="titulo-listado"><?= t('Presupuestos') ?></h2>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-listado">
          <table class="tabla" data-tabla-filtrable>
            <thead><tr><th scope="col">N.º</th><th scope="col"><?= t('Fecha') ?></th><th scope="col"><?= t('Artículos') ?></th><th scope="col" class="tabla__numero"><?= t('Total') ?></th><th scope="col"><?= t('Estado') ?></th></tr></thead>
            <tbody>
<?php foreach ($presupuestos as $p): ?>
              <tr data-estado="<?= e($p['estado']) ?>"><td><strong><?= e(numero($p['id'])) ?></strong></td><td><?= e(fecha($p['creado_en'])) ?></td><td><strong><a href="presupuesto.php?id=<?= (int) $p['id'] ?>"><?= e(resumen_articulos($p['lineas'])) ?></a></strong><small><?= e(t(count($p['lineas']) === 1 ? '1 artículo' : '{n} artículos', ['n' => count($p['lineas'])])) ?></small></td><td class="tabla__numero"><?= $p['importe'] === null ? t('Pendiente') : e(euros($p['importe'])) ?></td><td><?= etiqueta_cliente($p['estado']) ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden><?= t('No hay nada con esos filtros.') ?></p>
        <p class="listado__pie"><span><?= t('Mostrando') ?> <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
