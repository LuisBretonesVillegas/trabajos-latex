<?php
/* Página: admin/clientes-editar.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Si se ha enviado el formulario: se valida, se guarda o se borra y se
   redirige (php/panel-formularios.php). Si no, se enseña la página. */
require RAIZ . '/php/panel-formularios.php';
procesar_formulario_panel('clientes');

$pagina = [
  'titulo'      => 'Editar clientes | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'clientes-editar',
  'seccion'     => 'clientes',
  'guiones'     => ['panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="clientes.php">Clientes registrados</a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span>Editar clientes</span></p>
        <div class="panel__cabecera"><h1>Editar clientes</h1></div>
        <p class="panel__entrada">Elija el cliente para cambiar sus datos o activar o desactivar su cuenta.</p>
        <section class="caja elegir">
          <div class="campo">
            <label class="campo__etiqueta" for="elegir">¿Qué cliente quiere editar?</label>
            <select class="campo__control" id="elegir" data-elegir="clientes" data-etiqueta="razon_social+contacto">
              <option value="">Elija de la lista…</option>
            </select>
            <p class="campo__ayuda">Todas las cuentas, activas y desactivadas.</p>
          </div>
        </section>
        <form method="post" data-validar data-servidor data-formulario="clientes" data-elegido hidden>
          <?= campo_token() ?>
          <input type="hidden" name="id">
          <p class="aviso con-margen" role="alert" hidden></p>
          <div class="panel__columnas">
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Datos del cliente</h2>
              <p class="texto-suave">Los campos con * son obligatorios.</p>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="cli-razon">Razón social o nombre*</label>
                <input class="campo__control" id="cli-razon" name="razon_social" type="text" required data-filtro="razon" aria-describedby="cli-razon-error" maxlength="150">
                <p class="campo__error" id="cli-razon-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="cli-cif">CIF o NIF*</label>
                <input class="campo__control" id="cli-cif" name="cif" type="text" required data-filtro="cif" aria-describedby="cli-cif-error" maxlength="15" autocapitalize="characters" spellcheck="false">
                <p class="campo__error" id="cli-cif-error"></p>
              </div>
            </div>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="cli-contacto">Persona de contacto*</label>
                <input class="campo__control" id="cli-contacto" name="contacto" type="text" required data-filtro="persona" aria-describedby="cli-contacto-error" maxlength="100">
                <p class="campo__error" id="cli-contacto-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="cli-telefono">Teléfono*</label>
                <input class="campo__control" id="cli-telefono" name="telefono" type="tel" required data-filtro="telefono" aria-describedby="cli-telefono-error" maxlength="20" inputmode="tel">
                <p class="campo__error" id="cli-telefono-error"></p>
              </div>
            </div>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="cli-correo">Correo electrónico (usuario)*</label>
                <input class="campo__control" id="cli-correo" name="login" type="email" required data-filtro="correo" aria-describedby="cli-correo-error" maxlength="120" inputmode="email">
                <p class="campo__error" id="cli-correo-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="cli-conocio">¿Cómo nos ha conocido?</label>
                <select class="campo__control" id="cli-conocio" name="como_nos_conocio"><option value="">No se sabe</option><option value="google">Google</option><option value="recomendacion">Recomendación</option><option value="otro">Otro</option></select>
              </div>
            </div>
            </section>
            </div>
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Cuenta</h2>
              <label class="interruptor">
                <span><strong>Cuenta activa</strong><small>Una cuenta desactivada no puede entrar</small></span>
                <input type="checkbox" name="activo" value="1" checked>
              </label>
              <div class="botones-caja">
                <button class="boton boton--naranja" type="submit">Guardar</button>
                <a class="boton boton--borde" href="clientes.php">Cancelar</a>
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
          <p class="texto-suave">Borra este cliente de la base de datos. No se puede deshacer.</p>
          <label class="opcion"><input type="checkbox" name="confirmar" value="si" required> <span>Sí, quiero eliminar este cliente</span></label>
          <div class="botones-caja"><button class="boton boton--peligro" type="submit">Eliminar</button></div>
        </form>

    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
