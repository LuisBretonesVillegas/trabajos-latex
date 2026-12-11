<?php
/* Página: admin/trabajos-editar.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Si se ha enviado el formulario: se valida, se guarda o se borra y se
   redirige (php/panel-formularios.php). Si no, se enseña la página. */
require RAIZ . '/php/panel-formularios.php';
procesar_formulario_panel('trabajos');

$pagina = [
  'titulo'      => 'Editar trabajos | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'trabajos-editar',
  'seccion'     => 'trabajos',
  'guiones'     => ['panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="trabajos.php">Trabajos destacados</a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span>Editar trabajos</span></p>
        <div class="panel__cabecera"><h1>Editar trabajos</h1></div>
        <p class="panel__entrada">Elija el trabajo para cambiarlo, o para enseñarlo u ocultarlo en Inicio.</p>
        <section class="caja elegir">
          <div class="campo">
            <label class="campo__etiqueta" for="elegir">¿Qué trabajo quiere editar?</label>
            <select class="campo__control" id="elegir" data-elegir="trabajos" data-etiqueta="titulo">
              <option value="">Elija de la lista…</option>
            </select>
            <p class="campo__ayuda">Todos los trabajos, visibles u ocultos.</p>
          </div>
        </section>
        <form method="post" enctype="multipart/form-data" data-validar data-servidor data-formulario="trabajos" data-elegido hidden>
          <?= campo_token() ?>
          <input type="hidden" name="id">
          <p class="aviso con-margen" role="alert" hidden></p>
          <div class="panel__columnas">
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Datos del trabajo</h2>
              <p class="texto-suave">Los campos con * son obligatorios.</p>
              <div class="campo">
                <label class="campo__etiqueta" for="tra-titulo">Título*</label>
                <input class="campo__control" id="tra-titulo" name="titulo" type="text" required data-filtro="texto" aria-describedby="tra-titulo-error" maxlength="120">
                <p class="campo__error" id="tra-titulo-error"></p>
              </div>
            <div class="formulario__fila formulario__fila--3">
              <div class="campo">
                <label class="campo__etiqueta" for="tra-servicio">Servicio*</label>
                <select class="campo__control" id="tra-servicio" name="servicio_id" required data-filtro="lista" aria-describedby="tra-servicio-error"><option value="">Elija el servicio…</option><option value="elevacion_operador">Elevación con operador</option><option value="transporte">Transporte de maquinaria</option><option value="reparacion_montaje">Reparación y montaje</option></select>
                <p class="campo__error" id="tra-servicio-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="tra-municipio">Municipio</label>
                <input class="campo__control" id="tra-municipio" name="municipio" type="text" data-filtro="texto" aria-describedby="tra-municipio-error" maxlength="80">
                <p class="campo__error" id="tra-municipio-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="tra-anio">Año</label>
                <input class="campo__control" id="tra-anio" name="anio" type="text" data-filtro="anio" aria-describedby="tra-anio-error" maxlength="4" inputmode="numeric">
                <p class="campo__error" id="tra-anio-error"></p>
              </div>
            </div>
              <div class="campo">
                <label class="campo__etiqueta" for="tra-descripcion">Descripción</label>
                <textarea class="campo__control" id="tra-descripcion" name="descripcion" data-filtro="mensaje" aria-describedby="tra-descripcion-error" rows="3" maxlength="300"></textarea>
                <p class="campo__ayuda">Máximo 300 caracteres.</p>
                <p class="campo__error" id="tra-descripcion-error"></p>
              </div>
            </section>
            </div>
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Cliente y publicación</h2>
              <div class="campo">
                <label class="campo__etiqueta" for="tra-cliente">Nombre del cliente</label>
                <input class="campo__control" id="tra-cliente" name="nombre_cliente" type="text" data-filtro="texto" aria-describedby="tra-cliente-error" maxlength="120">
                <p class="campo__error" id="tra-cliente-error"></p>
              </div>
              <label class="interruptor">
                <span><strong>El cliente autoriza publicar su nombre</strong><small>Sin permiso, el nombre no sale en la web</small></span>
                <input type="checkbox" name="autoriza_nombre" value="1">
              </label>
              <label class="interruptor">
                <span><strong>Visible en Inicio</strong><small>Se enseña en «Trabajos destacados»</small></span>
                <input type="checkbox" name="visible_inicio" value="1" checked>
              </label>
              <!-- Las fotos guardadas las pone js/panel.js al elegir el trabajo -->
              <div class="fotos-actuales" data-fotos hidden></div>
              <label class="opcion"><input type="checkbox" name="quitar_fotos" value="1"> <span>Quitar las fotos actuales (las nuevas que suba las sustituyen)</span></label>
              <div class="campo subir-fotos">
                <label class="campo__etiqueta" for="tra-fotos">Fotos (de 1 a 4)</label>
                <input id="tra-fotos" name="fotos[]" type="file" accept="image/jpeg,image/png" multiple data-filtro="fotos" data-maximo="4" aria-describedby="tra-fotos-error">
                <p class="campo__error" id="tra-fotos-error"></p>
              </div>
              <div class="botones-caja">
                <button class="boton boton--naranja" type="submit">Guardar</button>
                <a class="boton boton--borde" href="trabajos.php">Cancelar</a>
              </div>
            </section>
            </div>
          </div>
        </form>
        <!-- Eliminar: formulario aparte, con casilla de confirmación -->
        <form class="caja caja-eliminar" method="post" data-elegido hidden>
          <?= campo_token() ?>
          <input type="hidden" name="id">
          <input type="hidden" name="accion" value="borrar">
          <h2>Eliminar</h2>
          <p class="texto-suave">Borra este trabajo de la base de datos. No se puede deshacer.</p>
          <label class="opcion"><input type="checkbox" name="confirmar" value="si" required> <span>Sí, quiero eliminar este trabajo</span></label>
          <div class="botones-caja"><button class="boton boton--peligro" type="submit">Eliminar</button></div>
        </form>

    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
