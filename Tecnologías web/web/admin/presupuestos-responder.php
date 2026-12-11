<?php
/* Página: admin/presupuestos-responder.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Si se ha enviado el formulario: se valida, se guarda o se borra y se
   redirige (php/panel-formularios.php). Si no, se enseña la página. */
require RAIZ . '/php/panel-formularios.php';
procesar_formulario_panel('presupuestos');

$pagina = [
  'titulo'      => 'Responder presupuestos | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'presupuestos-responder',
  'seccion'     => 'presupuestos',
  'guiones'     => ['panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="presupuestos.php">Presupuestos solicitados</a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span>Responder</span></p>
        <div class="panel__cabecera"><h1>Responder presupuestos</h1></div>
        <p class="panel__entrada">Elija la solicitud, revise lo que pide el cliente y envíele el presupuesto.</p>
        <section class="caja elegir">
          <div class="campo">
            <label class="campo__etiqueta" for="elegir">¿Qué solicitud quiere responder?</label>
            <select class="campo__control" id="elegir" data-elegir="presupuestos" data-etiqueta="numero+contacto+empresa">
              <option value="">Elija de la lista…</option>
            </select>
            <p class="campo__ayuda">Todas las solicitudes, con su estado. Las aceptadas y las cerradas ya no se pueden cambiar.</p>
          </div>
        </section>
        <form method="post" data-validar data-servidor data-formulario="presupuestos" data-elegido hidden>
          <?= campo_token() ?>
          <input type="hidden" name="id">
          <p class="aviso con-margen" role="alert" hidden></p>
          <div class="panel__columnas">
            <div class="panel__apilado">
            <section class="caja">
              <h2>Solicitud n.º <span data-dato="numero"></span></h2>
              <p class="texto-suave">Recibida el <span data-dato="fecha"></span>, <span data-dato="articulos"></span> artículos, obra en <span data-dato="municipio_obra"></span>. Estado: <strong data-dato="estado_texto"></strong></p>
              <p><strong>Artículos:</strong> <span data-dato="lista_articulos"></span></p>
              <div class="mensaje">
                <span class="mensaje__inicial" aria-hidden="true">C</span>
                <p class="mensaje__texto"><span data-dato="mensaje"></span><small>Mensaje del cliente</small></p>
              </div>
            </section>
            <section class="caja formulario">
              <h2>Enviar presupuesto</h2>
              <p class="texto-suave">El cliente lo verá en «Mis presupuestos» y recibirá un correo.</p>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="res-importe">Importe ofertado, IVA incluido (€)*</label>
                <input class="campo__control" id="res-importe" name="importe" type="text" required data-filtro="precio" aria-describedby="res-importe-error" inputmode="decimal" maxlength="12">
                <p class="campo__error" id="res-importe-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="res-validez">Válido hasta*</label>
                <input class="campo__control" id="res-validez" name="validez_hasta" type="date" required data-filtro="fecha" aria-describedby="res-validez-error">
                <p class="campo__error" id="res-validez-error"></p>
              </div>
            </div>
              <div class="campo">
                <label class="campo__etiqueta" for="res-condicion">Condición del precio*</label>
                <select class="campo__control" id="res-condicion" name="condicion" required data-filtro="lista" aria-describedby="res-condicion-error"><option value="estandar">Estándar</option><option value="cliente_habitual">Cliente habitual</option><option value="pack">Pack de varios artículos</option></select>
                <p class="campo__error" id="res-condicion-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="res-respuesta">Mensaje para el cliente*</label>
                <textarea class="campo__control" id="res-respuesta" name="respuesta" required data-filtro="mensaje" aria-describedby="res-respuesta-error" rows="4" maxlength="1000"></textarea>
                <p class="campo__error" id="res-respuesta-error"></p>
              </div>
              <div class="botones-caja">
                <button class="boton boton--naranja" type="submit">Enviar presupuesto al cliente</button>
              </div>
            </section>
            </div>
            <div class="panel__apilado">
            <section class="caja">
              <h2>Cliente</h2>
              <dl class="datos-lista">
                <div><dt>Nombre</dt><dd data-dato="contacto"></dd></div>
                <div><dt>Empresa</dt><dd data-dato="empresa"></dd></div>
                <div><dt>Teléfono</dt><dd data-dato="telefono"></dd></div>
                <div><dt>Correo</dt><dd data-dato="email"></dd></div>
              </dl>
              <p class="contactos-rapidos con-margen-arriba">
                <a class="boton" href="#" data-enlace="tel|telefono"><span class="icono icono-telefono" aria-hidden="true"></span> Llamar</a>
                <a class="boton boton--verde" href="#" data-enlace="whatsapp|telefono"><span class="icono icono-mensaje" aria-hidden="true"></span> WhatsApp</a>
                <a class="boton boton--borde" href="#" data-enlace="correo|email"><span class="icono icono-correo" aria-hidden="true"></span> Correo</a>
              </p>
            </section>
            <section class="caja formulario">
              <h2>Nota interna</h2>
              <p class="texto-suave">Solo la ve administración.</p>
              <div class="campo">
                <label class="campo__etiqueta" for="res-nota">Nota</label>
                <textarea class="campo__control" id="res-nota" name="nota_interna" data-filtro="mensaje" aria-describedby="res-nota-error" rows="3" maxlength="1000"></textarea>
                <p class="campo__error" id="res-nota-error"></p>
              </div>
            </section>
            </div>
          </div>
        </form>
        <!-- Cerrar sin acuerdo: formulario aparte, porque no necesita importe ni mensaje -->
        <form class="caja caja-eliminar" method="post" data-elegido hidden>
          <?= campo_token() ?>
          <input type="hidden" name="id">
          <input type="hidden" name="accion" value="cerrar">
          <h2>Cerrar sin acuerdo</h2>
          <p class="texto-suave">Si no se va a llegar a un acuerdo, la solicitud se cierra y el cliente lo ve en «Mis presupuestos».</p>
          <div class="botones-caja"><button class="boton boton--borde" type="submit">Cerrar la solicitud sin acuerdo</button></div>
        </form>

        <!-- Eliminar: formulario aparte, con casilla de confirmación -->
        <form class="caja caja-eliminar" method="post" data-elegido hidden>
          <?= campo_token() ?>
          <input type="hidden" name="id">
          <input type="hidden" name="accion" value="borrar">
          <h2>Eliminar</h2>
          <p class="texto-suave">Borra esta solicitud de la base de datos. No se puede deshacer.</p>
          <label class="opcion"><input type="checkbox" name="confirmar" value="si" required> <span>Sí, quiero eliminar esta solicitud</span></label>
          <div class="botones-caja"><button class="boton boton--peligro" type="submit">Eliminar</button></div>
        </form>

    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
