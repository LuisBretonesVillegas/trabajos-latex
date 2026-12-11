<?php
/* Página: admin/maquinas-editar.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Si se ha enviado el formulario: se valida, se guarda o se borra y se
   redirige (php/panel-formularios.php). Si no, se enseña la página. */
require RAIZ . '/php/panel-formularios.php';
procesar_formulario_panel('maquinas');

$pagina = [
  'titulo'      => 'Editar máquinas | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'maquinas-editar',
  'seccion'     => 'catalogo',
  'guiones'     => ['panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="catalogo.php">Catálogo</a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span>Editar máquinas</span></p>
        <div class="panel__cabecera"><h1>Editar máquinas</h1></div>
        <p class="panel__entrada">Elija la máquina y cambie lo que necesite: datos, precio, fotos, publicación o si sale destacada en Inicio.</p>
        <section class="caja elegir">
          <div class="campo">
            <label class="campo__etiqueta" for="elegir">¿Qué máquina quiere editar?</label>
            <select class="campo__control" id="elegir" data-elegir="maquinas" data-etiqueta="nombre+anio">
              <option value="">Elija de la lista…</option>
            </select>
            <p class="campo__ayuda">Están todas: publicadas, borradores, ocultas y vendidas.</p>
          </div>
        </section>
        <form method="post" enctype="multipart/form-data" data-validar data-servidor data-formulario="maquinas" data-elegido hidden>
          <?= campo_token() ?>
          <input type="hidden" name="id">
          <p class="aviso con-margen" role="alert" hidden></p>
          <div class="panel__columnas">
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Datos de la máquina</h2>
              <p class="texto-suave">Los campos con * son obligatorios.</p>
              <div class="campo">
                <label class="campo__etiqueta" for="maq-nombre">Nombre*</label>
                <input class="campo__control" id="maq-nombre" name="nombre" type="text" required data-filtro="texto" aria-describedby="maq-nombre-error" maxlength="120">
                <p class="campo__ayuda">Como lo buscaría un cliente: tipo de máquina y altura o capacidad.</p>
                <p class="campo__error" id="maq-nombre-error"></p>
              </div>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="maq-tipo">Tipo*</label>
                <select class="campo__control" id="maq-tipo" name="tipo" required data-filtro="lista" aria-describedby="maq-tipo-error"><option value="">Elija el tipo…</option><option value="plataforma_elevadora">Plataforma elevadora</option><option value="manipulador_telescopico">Manipulador telescópico</option><option value="grua">Grúa</option><option value="vehiculo_transporte">Vehículo de transporte</option></select>
                <p class="campo__error" id="maq-tipo-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="maq-anio">Año*</label>
                <input class="campo__control" id="maq-anio" name="anio" type="text" required data-filtro="anio" aria-describedby="maq-anio-error" maxlength="4" inputmode="numeric">
                <p class="campo__error" id="maq-anio-error"></p>
              </div>
            </div>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="maq-marca">Marca</label>
                <input class="campo__control" id="maq-marca" name="marca" type="text" data-filtro="texto" aria-describedby="maq-marca-error" maxlength="60">
                <p class="campo__error" id="maq-marca-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="maq-modelo">Modelo</label>
                <input class="campo__control" id="maq-modelo" name="modelo" type="text" data-filtro="texto" aria-describedby="maq-modelo-error" maxlength="60">
                <p class="campo__error" id="maq-modelo-error"></p>
              </div>
            </div>
              <fieldset class="opciones-tarjeta">
                <legend>Estado*</legend>
                <label class="opcion-tarjeta"><input type="radio" name="estado" value="nueva"> <span><strong>Nueva</strong></span></label>
                <label class="opcion-tarjeta"><input type="radio" name="estado" value="segunda_mano_revisada" checked> <span><strong>Segunda mano revisada</strong></span></label>
              </fieldset>
              <fieldset class="opciones-tarjeta">
                <legend>Modalidad*</legend>
                <label class="opcion-tarjeta"><input type="radio" name="modalidad" value="venta"> <span><strong>Venta</strong></span></label>
                <label class="opcion-tarjeta"><input type="radio" name="modalidad" value="alquiler"> <span><strong>Alquiler</strong></span></label>
                <label class="opcion-tarjeta"><input type="radio" name="modalidad" value="ambas" checked> <span><strong>Las dos</strong></span></label>
              </fieldset>
            </section>
            <section class="caja formulario">
              <h2>Precio</h2>
              <p class="texto-suave">Precio con IVA incluido, tal como se muestra en la ficha y en el listado.</p>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="maq-venta">Precio de venta, IVA incluido (€)</label>
                <input class="campo__control" id="maq-venta" name="precio_venta" type="text" data-filtro="precio" aria-describedby="maq-venta-error" inputmode="decimal" maxlength="12">
                <p class="campo__error" id="maq-venta-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="maq-alquiler">Alquiler por día, IVA incluido (€)</label>
                <input class="campo__control" id="maq-alquiler" name="precio_alquiler_dia" type="text" data-filtro="precio" aria-describedby="maq-alquiler-error" inputmode="decimal" maxlength="12">
                <p class="campo__error" id="maq-alquiler-error"></p>
              </div>
            </div>
              <label class="opcion"><input type="checkbox" name="precio_consultar" value="1"> <span><strong>Precio: consultar</strong></span></label>
              <p class="campo__ayuda">Márquelo si la máquina necesita un precio a medida: no se podrá comprar online, solo pedir presupuesto.</p>
            </section>
            <section class="caja formulario">
              <h2>Características básicas</h2>
              <p class="texto-suave">Hasta 5 datos técnicos. Salen en la tabla de la ficha.</p>
              <div class="caracteristica">
                <div class="campo"><input class="campo__control" id="car-dato-0" type="text" maxlength="60" aria-label="Dato 1" placeholder="Dato (ej.: Altura de trabajo)" name="caracteristica_dato_1" data-ruta="caracteristicas.0.0" data-filtro="texto"><p class="campo__error" id="car-dato-0-error"></p></div>
                <div class="campo"><input class="campo__control" id="car-valor-0" type="text" maxlength="60" aria-label="Valor 1" placeholder="Valor (ej.: 12 m)" name="caracteristica_valor_1" data-ruta="caracteristicas.0.1" data-filtro="texto"><p class="campo__error" id="car-valor-0-error"></p></div>
              </div>
              <div class="caracteristica">
                <div class="campo"><input class="campo__control" id="car-dato-1" type="text" maxlength="60" aria-label="Dato 2" placeholder="Dato (ej.: Altura de trabajo)" name="caracteristica_dato_2" data-ruta="caracteristicas.1.0" data-filtro="texto"><p class="campo__error" id="car-dato-1-error"></p></div>
                <div class="campo"><input class="campo__control" id="car-valor-1" type="text" maxlength="60" aria-label="Valor 2" placeholder="Valor (ej.: 12 m)" name="caracteristica_valor_2" data-ruta="caracteristicas.1.1" data-filtro="texto"><p class="campo__error" id="car-valor-1-error"></p></div>
              </div>
              <div class="caracteristica">
                <div class="campo"><input class="campo__control" id="car-dato-2" type="text" maxlength="60" aria-label="Dato 3" placeholder="Dato (ej.: Altura de trabajo)" name="caracteristica_dato_3" data-ruta="caracteristicas.2.0" data-filtro="texto"><p class="campo__error" id="car-dato-2-error"></p></div>
                <div class="campo"><input class="campo__control" id="car-valor-2" type="text" maxlength="60" aria-label="Valor 3" placeholder="Valor (ej.: 12 m)" name="caracteristica_valor_3" data-ruta="caracteristicas.2.1" data-filtro="texto"><p class="campo__error" id="car-valor-2-error"></p></div>
              </div>
              <div class="caracteristica">
                <div class="campo"><input class="campo__control" id="car-dato-3" type="text" maxlength="60" aria-label="Dato 4" placeholder="Dato (ej.: Altura de trabajo)" name="caracteristica_dato_4" data-ruta="caracteristicas.3.0" data-filtro="texto"><p class="campo__error" id="car-dato-3-error"></p></div>
                <div class="campo"><input class="campo__control" id="car-valor-3" type="text" maxlength="60" aria-label="Valor 4" placeholder="Valor (ej.: 12 m)" name="caracteristica_valor_4" data-ruta="caracteristicas.3.1" data-filtro="texto"><p class="campo__error" id="car-valor-3-error"></p></div>
              </div>
              <div class="caracteristica">
                <div class="campo"><input class="campo__control" id="car-dato-4" type="text" maxlength="60" aria-label="Dato 5" placeholder="Dato (ej.: Altura de trabajo)" name="caracteristica_dato_5" data-ruta="caracteristicas.4.0" data-filtro="texto"><p class="campo__error" id="car-dato-4-error"></p></div>
                <div class="campo"><input class="campo__control" id="car-valor-4" type="text" maxlength="60" aria-label="Valor 5" placeholder="Valor (ej.: 12 m)" name="caracteristica_valor_5" data-ruta="caracteristicas.4.1" data-filtro="texto"><p class="campo__error" id="car-valor-4-error"></p></div>
              </div>
            </section>
            <section class="caja formulario">
              <h2>Descripción</h2>
              <div class="campo">
                <label class="campo__etiqueta" for="maq-descripcion">Descripción</label>
                <textarea class="campo__control" id="maq-descripcion" name="descripcion" data-filtro="mensaje" aria-describedby="maq-descripcion-error" maxlength="600" rows="5"></textarea>
                <p class="campo__ayuda">Máximo 600 caracteres.</p>
                <p class="campo__error" id="maq-descripcion-error"></p>
              </div>
            </section>
            </div>
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Fotos (hasta 8)</h2>
              <p class="texto-suave">La primera es la principal. JPG o PNG, hasta 5 MB cada una.</p>
              <!-- Las fotos guardadas las pone js/panel.js al elegir la máquina -->
              <div class="fotos-actuales" data-fotos hidden></div>
              <label class="opcion"><input type="checkbox" name="quitar_fotos" value="1"> <span>Quitar las fotos actuales (las nuevas que suba las sustituyen)</span></label>
              <div class="campo subir-fotos">
                <label class="campo__etiqueta" for="maq-fotos">Subir fotos</label>
                <input id="maq-fotos" name="fotos[]" type="file" accept="image/jpeg,image/png" multiple data-filtro="fotos" data-maximo="8" aria-describedby="maq-fotos-error">
                <p class="campo__error" id="maq-fotos-error"></p>
              </div>
            </section>
            <section class="caja formulario">
              <h2>Publicación</h2>
              <div class="campo">
                <label class="campo__etiqueta" for="maq-publicacion">Estado de publicación*</label>
                <select class="campo__control" id="maq-publicacion" name="estado_publicacion" required data-filtro="lista" aria-describedby="maq-publicacion-error"><option value="borrador">Borrador</option><option value="publicada">Publicada</option><option value="oculta">Oculta</option><option value="vendida_alquilada">Vendida o alquilada</option></select>
                <p class="campo__error" id="maq-publicacion-error"></p>
              </div>
              <label class="interruptor">
                <span><strong>Destacada en Inicio</strong><small>Se ven de 3 a 6 en Inicio</small></span>
                <input type="checkbox" name="destacada" value="1">
              </label>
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
          <p class="texto-suave">Borra esta máquina de la base de datos. No se puede deshacer.</p>
          <label class="opcion"><input type="checkbox" name="confirmar" value="si" required> <span>Sí, quiero eliminar esta máquina</span></label>
          <div class="botones-caja"><button class="boton boton--peligro" type="submit">Eliminar</button></div>
        </form>

    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
