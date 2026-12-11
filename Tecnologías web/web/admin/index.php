<?php
/* Página: admin/index.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/panel.php';

/* «Marcar como leído» en los mensajes del formulario de contacto.
   El rol se comprueba antes de tocar nada (el marco lo comprueba después). */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  requerir_rol('administrador', 'acceso.php');
  $id = filter_var(campo('id'), FILTER_VALIDATE_INT);
  if (token_valido() && $id) ejecutar('UPDATE mensajes_contacto SET leido = TRUE WHERE id = ?', [$id]);
  redirigir('index.php#titulo-mensajes');
}
$n = panel_contadores();   // números de las cuatro tarjetas
/* Los mensajes sin leer primero; de los leídos, solo los últimos */
$mensajes = consultar('SELECT id, nombre, email, telefono, mensaje, leido, creado_en
                         FROM mensajes_contacto ORDER BY leido, creado_en DESC LIMIT 10');

$pagina = [
  'titulo'      => 'Panel de administración | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'panel',
  'seccion'     => 'panel',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="antetitulo"><time id="fecha-hoy"></time></p>
        <h1>Panel de administración</h1>
        <p class="panel__entrada">Lo que tiene pendiente hoy, de un vistazo.</p>

        <div class="contadores">
          <div class="contador contador--pendiente">
            <span class="contador__numero"><?= $n['presupuestos_pendientes'] ?></span>
            <span class="contador__icono"><span class="icono icono-documento" aria-hidden="true"></span></span>
            <p class="contador__texto">Presupuestos pendientes de Hermagas</p>
            <a class="enlace-flecha" href="presupuestos-responder.php">Responder <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador">
            <span class="contador__numero"><?= $n['presupuestos_mes'] ?></span>
            <span class="contador__icono"><span class="icono icono-euro" aria-hidden="true"></span></span>
            <p class="contador__texto">Presupuestos solicitados este mes</p>
            <a class="enlace-flecha" href="presupuestos.php">Ver presupuestos <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador contador--pendiente">
            <span class="contador__numero"><?= $n['pedidos_por_preparar'] ?></span>
            <span class="contador__icono"><span class="icono icono-camion" aria-hidden="true"></span></span>
            <p class="contador__texto">Pedidos nuevos, pendientes de preparar</p>
            <a class="enlace-flecha" href="pedidos-estado.php">Preparar <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
          <div class="contador">
            <span class="contador__numero"><?= $n['maquinas_publicadas'] ?></span>
            <span class="contador__icono"><span class="icono icono-caja" aria-hidden="true"></span></span>
            <p class="contador__texto">Máquinas publicadas</p>
            <a class="enlace-flecha" href="catalogo.php">Ver catálogo <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        </div>

        <section class="caja" aria-labelledby="titulo-presupuestos">
          <div class="caja__cabecera">
            <h2 id="titulo-presupuestos">Últimos presupuestos</h2>
            <a class="enlace-flecha" href="presupuestos.php">Ver todos <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-presupuestos">
          <table class="tabla">
            <thead><tr><th scope="col">N.º</th><th scope="col">Fecha</th><th scope="col">Nombre y empresa</th><th scope="col">Artículos</th><th scope="col">Estado</th></tr></thead>
            <tbody>
<?php foreach (array_slice(panel_presupuestos(), 0, 5) as $p): ?>
              <tr data-estado="<?= e($p['estado']) ?>"><td><strong><?= e($p['numero']) ?></strong></td><td><?= e($p['fecha']) ?></td><td><strong><?= e($p['contacto']) ?></strong><small><?= e($p['empresa']) ?></small></td><td><?= (int) $p['articulos'] ?></td><td><?= etiqueta_estado($p['estado']) ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        </section>

        <section class="caja" aria-labelledby="titulo-pedidos">
          <div class="caja__cabecera">
            <h2 id="titulo-pedidos">Últimos pedidos</h2>
            <a class="enlace-flecha" href="pedidos.php">Ver todos <span class="icono icono-flecha" aria-hidden="true"></span></a>
          </div>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-pedidos">
          <table class="tabla">
            <thead><tr><th scope="col">N.º</th><th scope="col">Fecha</th><th scope="col">Cliente</th><th scope="col">Origen</th><th scope="col" class="tabla__numero">Importe</th><th scope="col">Estado</th></tr></thead>
            <tbody>
<?php foreach (array_slice(panel_pedidos(), 0, 5) as $p): ?>
              <tr data-estado="<?= e($p['estado']) ?>"><td><strong><?= e($p['numero']) ?></strong></td><td><?= e($p['fecha']) ?></td><td><strong><?= e($p['contacto']) ?></strong><small><?= e($p['empresa']) ?></small></td><td><?= e($p['origen_texto']) ?></td><td class="tabla__numero"><?= e($p['importe']) ?></td><td><?= etiqueta_estado($p['estado']) ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        </section>
        <section class="caja" aria-labelledby="titulo-mensajes">
          <div class="caja__cabecera">
            <h2 id="titulo-mensajes">Mensajes de contacto</h2>
          </div>
<?php if (!$mensajes): ?>
          <p class="texto-suave">No ha llegado ningún mensaje por el formulario de contacto.</p>
<?php else: ?>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-mensajes">
          <table class="tabla">
            <thead><tr><th scope="col">Fecha</th><th scope="col">De</th><th scope="col">Mensaje</th><th scope="col">Estado</th></tr></thead>
            <tbody>
<?php foreach ($mensajes as $m): ?>
              <tr><td><?= e(fecha($m['creado_en'])) ?></td><td><strong><?= e($m['nombre']) ?></strong><small><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a><?= $m['telefono'] ? ', ' . e($m['telefono']) : '' ?></small></td><td><?= nl2br(e($m['mensaje'])) ?></td>
                <td><?php if ($m['leido']): ?>Leído<?php else: ?><form method="post"><?= campo_token() ?><input type="hidden" name="id" value="<?= (int) $m['id'] ?>"><button class="boton boton--borde" type="submit">Marcar como leído</button></form><?php endif; ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
<?php endif; ?>
        </section>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
