<?php
/* Página: admin/pedidos-estado.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Si se ha enviado el formulario: se valida, se guarda o se borra y se
   redirige (php/panel-formularios.php). Si no, se enseña la página. */
require RAIZ . '/php/panel-formularios.php';
procesar_formulario_panel('pedidos');

$pagina = [
  'titulo'      => 'Cambiar estado de pedidos | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'pedidos-estado',
  'seccion'     => 'pedidos',
  'guiones'     => ['panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="pedidos.php">Seguimiento de pedidos</a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span>Cambiar estado</span></p>
        <div class="panel__cabecera"><h1>Cambiar estado de pedidos</h1></div>
        <p class="panel__entrada">Elija el pedido y márquelo como en preparación o entregado. El cliente recibe un correo en cada cambio.</p>
        <section class="caja elegir">
          <div class="campo">
            <label class="campo__etiqueta" for="elegir">¿Qué pedido quiere actualizar?</label>
            <select class="campo__control" id="elegir" data-elegir="pedidos" data-etiqueta="numero+contacto+importe">
              <option value="">Elija de la lista…</option>
            </select>
            <p class="campo__ayuda">Todos los pedidos. Un pedido es una venta cobrada: no se borra, solo cambia de estado.</p>
          </div>
        </section>
        <form method="post" data-validar data-servidor data-formulario="pedidos" data-elegido hidden>
          <?= campo_token() ?>
          <input type="hidden" name="id">
          <p class="aviso con-margen" role="alert" hidden></p>
          <div class="panel__columnas">
            <div class="panel__apilado">
            <section class="caja">
              <h2>Pedido n.º <span data-dato="numero"></span></h2>
              <p class="texto-suave">Pagado el <span data-dato="fecha"></span>, <span data-dato="origen_texto"></span></p>
              <dl class="datos-lista">
                <div><dt>Artículos</dt><dd data-dato="articulos"></dd></div>
                <div><dt>Entrega</dt><dd data-dato="entrega_texto"></dd></div>
                <div><dt>Importe</dt><dd data-dato="importe"></dd></div>
                <div><dt>Referencia del pago</dt><dd data-dato="referencia_pago"></dd></div>
              </dl>
            </section>
            </div>
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Estado del pedido</h2>
              <p class="texto-suave">Pagado → En preparación → Entregado.</p>
              <fieldset class="opciones-tarjeta opciones-tarjeta--columna">
                <legend>Estado*</legend>
                <label class="opcion-tarjeta"><input type="radio" name="estado" value="pagado"> <span><strong>Pagado</strong><small>Recibido el pago; aún sin preparar</small></span></label>
                <label class="opcion-tarjeta"><input type="radio" name="estado" value="en_preparacion"> <span><strong>En preparación</strong><small>Revisando la máquina y acordando la entrega</small></span></label>
                <label class="opcion-tarjeta"><input type="radio" name="estado" value="entregado"> <span><strong>Entregado</strong><small>En la obra o recogido en el taller</small></span></label>
              </fieldset>
              <div class="botones-caja">
                <button class="boton boton--naranja" type="submit">Guardar estado y avisar al cliente</button>
              </div>
            </section>
            <section class="caja">
              <h2>Cliente</h2>
              <dl class="datos-lista">
                <div><dt>Nombre</dt><dd data-dato="contacto"></dd></div>
                <div><dt>Empresa</dt><dd data-dato="empresa"></dd></div>
                <div><dt>Teléfono</dt><dd data-dato="telefono"></dd></div>
                <div><dt>Correo</dt><dd data-dato="email"></dd></div>
              </dl>
            </section>
            </div>
          </div>
        </form>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
