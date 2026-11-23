<?php
/* Página: admin/catalogo.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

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
              <tr data-clase="maquina" data-tipo="plataforma_elevadora" data-estado="publicada"><td><img class="tabla__foto" src="../img/tijera-12m.jpg" alt="" width="960" height="640" loading="lazy"></td><td><strong>Plataforma de tijera 12 m</strong><small>Plataforma elevadora, 2019</small></td><td>Alquiler</td><td>114,95 €/día</td><td>Sí</td><td><span class="etiqueta etiqueta--verde">Publicada</span></td></tr>
              <tr data-clase="maquina" data-tipo="manipulador_telescopico" data-estado="publicada"><td><img class="tabla__foto" src="../img/manipulador-14m.jpg" alt="" width="960" height="640" loading="lazy"></td><td><strong>Manipulador telescópico 14 m</strong><small>Manipulador telescópico, 2018</small></td><td>Venta</td><td>58.685 €</td><td>Sí</td><td><span class="etiqueta etiqueta--verde">Publicada</span></td></tr>
              <tr data-clase="maquina" data-tipo="grua" data-estado="publicada"><td><img class="tabla__foto" src="../img/grua.jpg" alt="" width="960" height="640" loading="lazy"></td><td><strong>Grúa autopropulsada 40 t</strong><small>Grúa, 2015</small></td><td>Venta y alquiler</td><td>Consultar</td><td>Sí</td><td><span class="etiqueta etiqueta--verde">Publicada</span></td></tr>
              <tr data-clase="maquina" data-tipo="plataforma_elevadora" data-estado="publicada"><td><img class="tabla__foto" src="../img/articulada-16m.jpg" alt="" width="960" height="640" loading="lazy"></td><td><strong>Plataforma articulada 16 m</strong><small>Plataforma elevadora, 2020</small></td><td>Alquiler</td><td>193,60 €/día</td><td>Sí</td><td><span class="etiqueta etiqueta--verde">Publicada</span></td></tr>
              <tr data-clase="maquina" data-tipo="vehiculo_transporte" data-estado="publicada"><td><img class="tabla__foto" src="../img/transporte.jpg" alt="" width="960" height="640" loading="lazy"></td><td><strong>Góndola de transporte de 3 ejes</strong><small>Vehículo de transporte, 2014</small></td><td>Venta</td><td>26.620 €</td><td>No</td><td><span class="etiqueta etiqueta--verde">Publicada</span></td></tr>
              <tr data-clase="maquina" data-tipo="manipulador_telescopico" data-estado="borrador"><td><img class="tabla__foto" src="../img/manipulador-14m.jpg" alt="" width="960" height="640" loading="lazy"></td><td><strong>Manipulador telescópico 9 m</strong><small>Manipulador telescópico, 2013</small></td><td>Venta</td><td>Consultar</td><td>No</td><td><span class="etiqueta etiqueta--gris">Borrador</span></td></tr>
              <tr data-clase="servicio" data-tipo="" data-estado="publicada"><td><img class="tabla__foto" src="../img/grua-con-operador.jpg" alt="" width="960" height="640" loading="lazy"></td><td><strong>Elevación con operador</strong><small>Servicio</small></td><td>Servicio</td><td>387,20 €/día</td><td>—</td><td><span class="etiqueta etiqueta--verde">Publicada</span></td></tr>
              <tr data-clase="servicio" data-tipo="" data-estado="publicada"><td><img class="tabla__foto" src="../img/transporte.jpg" alt="" width="960" height="640" loading="lazy"></td><td><strong>Transporte de maquinaria</strong><small>Servicio</small></td><td>Servicio</td><td>1,45 €/km</td><td>—</td><td><span class="etiqueta etiqueta--verde">Publicada</span></td></tr>
              <tr data-clase="servicio" data-tipo="" data-estado="publicada"><td><img class="tabla__foto" src="../img/taller.jpg" alt="" width="960" height="640" loading="lazy"></td><td><strong>Reparación y montaje</strong><small>Servicio</small></td><td>Servicio</td><td>Consultar</td><td>—</td><td><span class="etiqueta etiqueta--verde">Publicada</span></td></tr>
            </tbody>
          </table>
        </div>
        <p class="listado__vacio" id="listado-vacio" hidden>No hay nada con esos filtros.</p>
        <p class="listado__pie"><span>Mostrando <span id="listado-cuenta"></span></span></p>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
