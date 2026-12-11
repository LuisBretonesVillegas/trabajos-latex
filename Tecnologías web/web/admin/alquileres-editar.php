<?php
/* Página: admin/alquileres-editar.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Si se ha enviado el formulario: se valida, se guarda o se borra y se
   redirige (php/panel-formularios.php). Si no, se enseña la página. */
require RAIZ . '/php/panel-formularios.php';
procesar_formulario_panel('alquileres');

$pagina = [
  'titulo'      => 'Editar alquileres | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'alquileres-editar',
  'seccion'     => 'alquileres',
  'guiones'     => ['panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="alquileres.php">Alquileres de clientes</a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span>Editar alquileres</span></p>
        <div class="panel__cabecera"><h1>Editar alquileres</h1></div>
        <p class="panel__entrada">Elija el alquiler para cambiar sus fechas o su estado, o para eliminarlo.</p>
        <section class="caja elegir">
          <div class="campo">
            <label class="campo__etiqueta" for="elegir">¿Qué alquiler quiere editar?</label>
            <select class="campo__control" id="elegir" data-elegir="alquileres" data-etiqueta="numero+cliente+maquina">
              <option value="">Elija de la lista…</option>
            </select>
            <p class="campo__ayuda">Reservados, en curso y finalizados.</p>
          </div>
        </section>
        <form method="post" data-validar data-servidor data-formulario="alquileres" data-elegido hidden>
          <?= campo_token() ?>
          <input type="hidden" name="id">
          <p class="aviso con-margen" role="alert" hidden></p>
          <div class="panel__columnas">
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Alquiler <span data-dato="numero"></span></h2>
              <p class="texto-suave">El alquiler sale de un pedido pagado: el cliente y la máquina son los de ese pedido.</p>
              <dl class="datos-lista">
                <div><dt>Cliente</dt><dd data-dato="cliente"></dd></div>
                <div><dt>Pedido</dt><dd data-dato="pedido"></dd></div>
                <div><dt>Máquina</dt><dd data-dato="maquina"></dd></div>
                <div><dt>Municipio de la obra</dt><dd data-dato="municipio_obra"></dd></div>
              </dl>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="alq-desde">Desde*</label>
                <input class="campo__control" id="alq-desde" name="fecha_inicio" type="date" required data-filtro="fecha-cualquiera" aria-describedby="alq-desde-error">
                <p class="campo__error" id="alq-desde-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="alq-hasta">Hasta*</label>
                <input class="campo__control" id="alq-hasta" name="fecha_fin" type="date" required data-filtro="fecha-cualquiera" aria-describedby="alq-hasta-error">
                <p class="campo__error" id="alq-hasta-error"></p>
              </div>
            </div>
              <p class="campo__ayuda">Si el cliente alarga o adelanta la obra, cambie aquí las fechas: se cambian también en su pedido.</p>
            </section>
            </div>
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Estado</h2>
              <fieldset class="opciones-tarjeta opciones-tarjeta--columna">
                <legend>Estado del alquiler*</legend>
                <label class="opcion-tarjeta"><input type="radio" name="estado" value="reservado" checked> <span><strong>Reservado</strong></span></label>
                <label class="opcion-tarjeta"><input type="radio" name="estado" value="en_curso"> <span><strong>En curso</strong></span></label>
                <label class="opcion-tarjeta"><input type="radio" name="estado" value="finalizado"> <span><strong>Finalizado</strong></span></label>
              </fieldset>
              <div class="botones-caja">
                <button class="boton boton--naranja" type="submit">Guardar</button>
                <a class="boton boton--borde" href="alquileres.php">Cancelar</a>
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
          <p class="texto-suave">Borra este alquiler de la base de datos. No se puede deshacer.</p>
          <label class="opcion"><input type="checkbox" name="confirmar" value="si" required> <span>Sí, quiero eliminar este alquiler</span></label>
          <div class="botones-caja"><button class="boton boton--peligro" type="submit">Eliminar</button></div>
        </form>

    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
