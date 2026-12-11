<?php
/* Página: admin/catalogo.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/panel.php';   // listados desde la base de datos

$pagina = [
  'titulo'      => 'Catálogo: máquinas y servicios | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'catalogo',
  'seccion'     => 'catalogo',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <div class="panel__cabecera"><h1>Catálogo: máquinas y servicios</h1></div>
        <p class="panel__entrada">Lo que se ve en la web. Este listado es de consulta: las operaciones están en el menú «Catálogo».</p>
        <p class="panel__operaciones"><span class="texto-suave">Operaciones:</span> <a class="boton boton--naranja" href="maquina-nueva.php">+ Nueva máquina</a> <a class="boton boton--borde" href="maquinas-editar.php">Editar máquinas</a> <a class="boton boton--borde" href="servicio-nuevo.php">+ Nuevo servicio</a> <a class="boton boton--borde" href="servicios-editar.php">Editar servicios</a></p>
        <div class="barra-filtros">
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-clase">Mostrar</label>
            <select class="campo__control" id="filtro-clase" data-filtra="clase"><option value="">Máquinas y servicios</option><option value="maquina">Máquinas</option><option value="servicio">Servicios</option></select>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-tipo">Tipo de máquina</label>
            <select class="campo__control" id="filtro-tipo" data-filtra="tipo"><option value="">Todos los tipos</option><option value="plataforma_elevadora">Plataforma elevadora</option><option value="manipulador_telescopico">Manipulador telescópico</option><option value="grua">Grúa</option><option value="vehiculo_transporte">Vehículo de transporte</option></select>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-estado">Estado</label>
            <select class="campo__control" id="filtro-estado" data-filtra="estado"><option value="">Todos los estados</option><option value="publicada">Publicada</option><option value="borrador">Borrador</option><option value="oculta">Oculta</option><option value="vendida_alquilada">Vendida</option></select>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-q">Buscar</label>
            <input class="campo__control" id="filtro-q" type="search" maxlength="60" placeholder="Nombre o modelo" data-filtra="q">
          </div>
        </div>
        <h2 class="solo-lectores" id="titulo-listado">Máquinas y servicios</h2>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-listado">
          <table class="tabla" data-tabla-filtrable>
            <thead><tr><th scope="col">Foto</th><th scope="col">Nombre</th><th scope="col">Modalidad</th><th scope="col">Precio o tarifa</th><th scope="col">En Inicio</th><th scope="col">Estado</th></tr></thead>
            <tbody>
<?php foreach (panel_maquinas() as $m):
        /* Precio como en la web: «Consultar», el de venta, el de alquiler o los dos */
        $precios = [];
        if ($m['precio_venta_num'] !== null) $precios[] = euros($m['precio_venta_num']);
        if ($m['precio_alquiler_num'] !== null) $precios[] = euros($m['precio_alquiler_num']) . '/día';
        $precio = $m['precio_consultar'] || !$precios ? 'Consultar' : implode(' o ', $precios); ?>
              <tr data-clase="maquina" data-tipo="<?= e($m['tipo']) ?>" data-estado="<?= e($m['estado_publicacion']) ?>"><td><img class="tabla__foto" src="../<?= e($m['fotos'][0] ?? 'img/taller.jpg') ?>" alt="" width="960" height="640" loading="lazy"></td><td><strong><?= e($m['nombre']) ?></strong><small><?= e(TIPOS_MAQUINA[$m['tipo']] . ', ' . $m['anio']) ?></small></td><td><?= e(MODALIDADES[$m['modalidad']]) ?></td><td><?= e($precio) ?></td><td><?= $m['destacada'] ? 'Sí' : 'No' ?></td><td><?= etiqueta_estado($m['estado_publicacion']) ?></td></tr>
<?php endforeach; ?>
<?php foreach (panel_servicios() as $s):
        $precio = $s['precio_consultar'] || $s['tarifa_num'] === null ? 'Consultar' : euros($s['tarifa_num']) . '/' . ['hora' => 'hora', 'dia' => 'día', 'km' => 'km', 'trayecto' => 'trayecto'][$s['unidad_tarifa']]; ?>
              <tr data-clase="servicio" data-tipo="" data-estado="<?= e($s['estado_publicacion']) ?>"><td><img class="tabla__foto" src="../img/<?= e(FOTOS_SERVICIO[$s['tipo']]) ?>" alt="" width="960" height="640" loading="lazy"></td><td><strong><?= e($s['nombre']) ?></strong><small>Servicio</small></td><td>Servicio</td><td><?= e($precio) ?></td><td>—</td><td><?= etiqueta_estado($s['estado_publicacion']) ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden>No hay nada con esos filtros.</p>
        <p class="listado__pie"><span>Mostrando <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
