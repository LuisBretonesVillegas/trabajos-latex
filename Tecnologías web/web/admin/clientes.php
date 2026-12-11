<?php
/* Página: admin/clientes.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/panel.php';   // listados desde la base de datos

$pagina = [
  'titulo'      => 'Clientes registrados | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'clientes',
  'seccion'     => 'clientes',
  'guiones'     => ['panel.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <div class="panel__cabecera"><h1>Clientes registrados</h1></div>
        <p class="panel__entrada">Cuentas de los clientes. Listado de consulta: las operaciones están en el menú «Clientes registrados».</p>
        <p class="panel__operaciones"><span class="texto-suave">Operaciones:</span> <a class="boton boton--naranja" href="cliente-nuevo.php">+ Nuevo cliente</a> <a class="boton boton--borde" href="clientes-editar.php">Editar clientes</a></p>
        <div class="barra-filtros">
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-activo">Cuenta</label>
            <select class="campo__control" id="filtro-activo" data-filtra="activo"><option value="">Todas</option><option value="si">Activas</option><option value="no">Desactivadas</option></select>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="filtro-q">Buscar</label>
            <input class="campo__control" id="filtro-q" type="search" maxlength="60" placeholder="Empresa, contacto o CIF" data-filtra="q">
          </div>
        </div>
        <h2 class="solo-lectores" id="titulo-listado">Clientes</h2>
        <div class="tabla-marco" tabindex="0" role="region" aria-labelledby="titulo-listado">
          <table class="tabla" data-tabla-filtrable>
            <thead><tr><th scope="col">Empresa y CIF</th><th scope="col">Contacto</th><th scope="col">Teléfono</th><th scope="col">Correo</th><th scope="col">Alta</th><th scope="col">Cuenta</th></tr></thead>
            <tbody>
<?php foreach (panel_clientes() as $c): ?>
              <tr data-activo="<?= $c['activo'] ? 'si' : 'no' ?>"><td><strong><?= e($c['razon_social']) ?></strong><small><?= e($c['cif']) ?></small></td><td><?= e($c['contacto']) ?></td><td><?= e($c['telefono']) ?></td><td><?= e($c['login']) ?></td><td><?= e($c['alta']) ?></td><td><?= $c['activo'] ? '<span class="etiqueta etiqueta--verde">Activa</span>' : '<span class="etiqueta etiqueta--gris">Desactivada</span>' ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden>No hay nada con esos filtros.</p>
        <p class="listado__pie"><span>Mostrando <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
