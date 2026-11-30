<?php
/* Página: cliente/presupuestos.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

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
              <tr data-estado="pendiente_cliente"><td><strong>0015</strong></td><td>05/11/2026</td><td><strong><a href="presupuesto.php"><?= t('Plataforma, elevación y grúa') ?></a></strong><small><?= t('3 artículos') ?></small></td><td class="tabla__numero">4.011,15 €</td><td><span class="etiqueta etiqueta--ambar"><?= t('Pendiente de su respuesta') ?></span></td></tr>
              <tr data-estado="aceptado"><td><strong>0009</strong></td><td>15/10/2026</td><td><strong><a href="presupuesto.php"><?= t('Transporte de maquinaria') ?></a></strong><small><?= t('Almería → Huércal-Overa') ?></small></td><td class="tabla__numero">380,00 €</td><td><span class="etiqueta etiqueta--verde"><?= t('Aceptado') ?></span></td></tr>
              <tr data-estado="cerrado_sin_acuerdo"><td><strong>0006</strong></td><td>02/10/2026</td><td><strong><a href="presupuesto.php"><?= t('Reparación de manipulador') ?></a></strong><small><?= t('En el taller de Hermagas') ?></small></td><td class="tabla__numero"><?= t('Consultar') ?></td><td><span class="etiqueta etiqueta--gris"><?= t('Cerrado sin acuerdo') ?></span></td></tr>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden><?= t('No hay nada con esos filtros.') ?></p>
        <p class="listado__pie"><span><?= t('Mostrando') ?> <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
