<?php
/* Página: admin/alquileres-editar.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Editar alquileres | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'alquileres-editar',
  'seccion'     => 'alquileres',
  'guiones'     => ['datos.js', 'maquinas.php', 'datos-panel.js', 'panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="alquileres.php">Alquileres de clientes</a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span>Editar alquileres</span></p>
        <div class="panel__cabecera"><h1>Editar alquileres</h1></div>
        <p class="panel__entrada">Elija el alquiler para cambiar sus fechas o su estado.</p>
        <section class="caja elegir">
          <div class="campo">
            <label class="campo__etiqueta" for="elegir">¿Qué alquiler quiere editar?</label>
            <select class="campo__control" id="elegir" data-elegir="alquileres" data-etiqueta="numero+cliente+maquina">
              <option value="">Elija de la lista…</option>
            </select>
            <p class="campo__ayuda">Reservados, en curso y finalizados.</p>
          </div>
        </section>
        <form action="#" method="post" data-validar data-correcto="Datos correctos. Se guardarán cuando esté programado el servidor." data-elegido>
          <p class="aviso con-margen" role="alert" hidden></p>
          <div class="panel__columnas">
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Datos del alquiler</h2>
              <p class="texto-suave">El alquiler sale de un pedido pagado: la máquina y las fechas son las de ese pedido.</p>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="alq-cliente">Cliente*</label>
                <select class="campo__control" id="alq-cliente" name="cliente_id" required data-filtro="lista" aria-describedby="alq-cliente-error"><option value="">Elija el cliente…</option><option value="2">Construcciones Almanzora SL</option><option value="3">Reformas Indalo SL</option><option value="4">Obras Cabo de Gata SL</option><option value="5">José Martín</option><option value="6">Transportes del Andarax SL</option></select>
                <p class="campo__error" id="alq-cliente-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="alq-pedido">Pedido*</label>
                <select class="campo__control" id="alq-pedido" name="pedido" required data-filtro="lista" aria-describedby="alq-pedido-error"><option value="">Elija el pedido…</option><option value="0008">0008, María López Ruiz</option><option value="0007">0007, José Martín</option><option value="0006">0006, Antonio Gómez</option></select>
                <p class="campo__error" id="alq-pedido-error"></p>
              </div>
            </div>
              <div class="campo">
                <label class="campo__etiqueta" for="alq-maquina">Máquina*</label>
                <input class="campo__control" id="alq-maquina" name="maquina" type="text" required data-filtro="texto" aria-describedby="alq-maquina-error" maxlength="120">
                <p class="campo__error" id="alq-maquina-error"></p>
              </div>
            <div class="formulario__fila formulario__fila--3">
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
              <div class="campo">
                <label class="campo__etiqueta" for="alq-obra">Municipio de la obra</label>
                <input class="campo__control" id="alq-obra" name="municipio_obra" type="text" data-filtro="texto" aria-describedby="alq-obra-error" maxlength="80">
                <p class="campo__error" id="alq-obra-error"></p>
              </div>
            </div>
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
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
