<?php
/* Página: admin/servicios-editar.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Si se ha enviado el formulario: se valida, se guarda o se borra y se
   redirige (php/panel-formularios.php). Si no, se enseña la página. */
require RAIZ . '/php/panel-formularios.php';
procesar_formulario_panel('servicios');

$pagina = [
  'titulo'      => 'Editar servicios | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'servicios-editar',
  'seccion'     => 'catalogo',
  'guiones'     => ['panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="catalogo.php">Catálogo</a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span>Editar servicios</span></p>
        <div class="panel__cabecera"><h1>Editar servicios</h1></div>
        <p class="panel__entrada">Elija el servicio y cambie su texto, su tarifa o su publicación.</p>
        <section class="caja elegir">
          <div class="campo">
            <label class="campo__etiqueta" for="elegir">¿Qué servicio quiere editar?</label>
            <select class="campo__control" id="elegir" data-elegir="servicios" data-etiqueta="nombre">
              <option value="">Elija de la lista…</option>
            </select>
            <p class="campo__ayuda">Los tres servicios de Hermagas.</p>
          </div>
        </section>
        <form method="post" data-validar data-servidor data-formulario="servicios" data-elegido hidden>
          <?= campo_token() ?>
          <input type="hidden" name="id">
          <p class="aviso con-margen" role="alert" hidden></p>
          <div class="panel__columnas">
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Datos del servicio</h2>
              <p class="texto-suave">Los campos con * son obligatorios.</p>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="ser-tipo">Tipo de servicio*</label>
                <select class="campo__control" id="ser-tipo" name="tipo" required data-filtro="lista" aria-describedby="ser-tipo-error"><option value="">Elija el tipo…</option><option value="elevacion_operador">Elevación con operador</option><option value="transporte">Transporte</option><option value="reparacion_montaje">Reparación y montaje</option></select>
                <p class="campo__error" id="ser-tipo-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="ser-nombre">Nombre*</label>
                <input class="campo__control" id="ser-nombre" name="nombre" type="text" required data-filtro="texto" aria-describedby="ser-nombre-error" maxlength="100">
                <p class="campo__error" id="ser-nombre-error"></p>
              </div>
            </div>
              <div class="campo">
                <label class="campo__etiqueta" for="ser-seo">Título para buscadores</label>
                <input class="campo__control" id="ser-seo" name="titulo_seo" type="text" data-filtro="texto" aria-describedby="ser-seo-error" maxlength="150">
                <p class="campo__ayuda">Ej.: «Elevación con operador en Almería».</p>
                <p class="campo__error" id="ser-seo-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="ser-descripcion">Descripción*</label>
                <textarea class="campo__control" id="ser-descripcion" name="descripcion" required data-filtro="mensaje" aria-describedby="ser-descripcion-error" rows="4" maxlength="900"></textarea>
                <p class="campo__ayuda">Máximo 120 palabras.</p>
                <p class="campo__error" id="ser-descripcion-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="ser-puntos">Qué incluye</label>
                <textarea class="campo__control" id="ser-puntos" name="puntos_incluye" data-filtro="mensaje" aria-describedby="ser-puntos-error" rows="4" maxlength="400"></textarea>
                <p class="campo__ayuda">De 3 a 4 puntos, uno por línea.</p>
                <p class="campo__error" id="ser-puntos-error"></p>
              </div>
            </section>
            </div>
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Tarifa y publicación</h2>
              <p class="texto-suave">Tarifa con IVA incluido.</p>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="ser-tarifa">Tarifa (€)</label>
                <input class="campo__control" id="ser-tarifa" name="tarifa" type="text" data-filtro="precio" aria-describedby="ser-tarifa-error" inputmode="decimal" maxlength="12">
                <p class="campo__error" id="ser-tarifa-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="ser-unidad">Por</label>
                <select class="campo__control" id="ser-unidad" name="unidad_tarifa"><option value="">—</option><option value="hora">Hora</option><option value="dia">Día</option><option value="km">Kilómetro</option><option value="trayecto">Trayecto</option></select>
              </div>
            </div>
              <label class="opcion"><input type="checkbox" name="precio_consultar" value="1"> <span><strong>Precio: consultar</strong></span></label>
              <div class="campo">
                <label class="campo__etiqueta" for="ser-publicacion">Estado de publicación*</label>
                <select class="campo__control" id="ser-publicacion" name="estado_publicacion" required data-filtro="lista" aria-describedby="ser-publicacion-error"><option value="borrador">Borrador</option><option value="publicada">Publicada</option><option value="oculta">Oculta</option></select>
                <p class="campo__error" id="ser-publicacion-error"></p>
              </div>
              <div class="botones-caja">
                <button class="boton boton--naranja" type="submit">Guardar</button>
                <a class="boton boton--borde" href="catalogo.php">Cancelar y volver al catálogo</a>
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
          <p class="texto-suave">Borra este servicio de la base de datos. No se puede deshacer.</p>
          <label class="opcion"><input type="checkbox" name="confirmar" value="si" required> <span>Sí, quiero eliminar este servicio</span></label>
          <div class="botones-caja"><button class="boton boton--peligro" type="submit">Eliminar</button></div>
        </form>

    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
