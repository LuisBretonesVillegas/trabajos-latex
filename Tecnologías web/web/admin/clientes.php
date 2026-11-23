<?php
/* Página: admin/clientes.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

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
              <tr data-activo="si"><td><strong>Construcciones Almanzora SL</strong><small>B04123451</small></td><td>María López Ruiz</td><td>600 12 34 56</td><td>maria@almanzora.es</td><td>12/09/2026</td><td><span class="etiqueta etiqueta--verde">Activa</span></td></tr>
              <tr data-activo="si"><td><strong>Reformas Indalo SL</strong><small>B04654323</small></td><td>Antonio Gómez</td><td>600 33 34 44</td><td>antonio@reformasindalo.es</td><td>20/09/2026</td><td><span class="etiqueta etiqueta--verde">Activa</span></td></tr>
              <tr data-activo="si"><td><strong>Obras Cabo de Gata SL</strong><small>B04789012</small></td><td>Carmen Ruiz Sola</td><td>600 55 56 66</td><td>carmen@obrascabodegata.es</td><td>01/10/2026</td><td><span class="etiqueta etiqueta--verde">Activa</span></td></tr>
              <tr data-activo="si"><td><strong>José Martín</strong><small>12345678Z</small></td><td>José Martín</td><td>600 77 78 88</td><td>jose.martin@correo.es</td><td>15/10/2026</td><td><span class="etiqueta etiqueta--verde">Activa</span></td></tr>
              <tr data-activo="no"><td><strong>Transportes del Andarax SL</strong><small>B04112231</small></td><td>Francisco Pérez</td><td>600 99 90 00</td><td>francisco@andarax.es</td><td>22/10/2026</td><td><span class="etiqueta etiqueta--gris">Desactivada</span></td></tr>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden>No hay nada con esos filtros.</p>
        <p class="listado__pie"><span>Mostrando <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
