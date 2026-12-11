<?php
/* Página: admin/alquiler-nuevo.php
   La cabecera, el menú y el pie salen del marco «panel-admin» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Si se ha enviado el formulario: se valida, se da de alta y se pasa a su
   página de edición (php/panel-formularios.php). Si no, se enseña la página. */
require RAIZ . '/php/panel-formularios.php';
procesar_formulario_panel('alquileres', true);

$pagina = [
  'titulo'      => 'Nuevo alquiler | Hermagas SL',
  'descripcion' => '',
  'marco'       => 'panel-admin',
  'pagina'      => 'alquiler-nuevo',
  'seccion'     => 'alquileres',
  'guiones'     => ['panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="alquileres.php">Alquileres de clientes</a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span>Nuevo alquiler</span></p>
        <div class="panel__cabecera"><h1>Nuevo alquiler</h1></div>
        <p class="panel__entrada">Registre un alquiler para que el cliente lo vea en su área.</p>
        <form method="post" data-validar data-servidor data-formulario="alquileres">
          <?= campo_token() ?>
          <p class="aviso con-margen" role="alert" hidden></p>
          <div class="panel__columnas">
            <div class="panel__apilado">
            <section class="caja formulario">
              <h2>Datos del alquiler</h2>
              <p class="texto-suave">El alquiler sale de un pedido pagado: elija la máquina alquilada y salen solos el cliente y las fechas.</p>
              <div class="campo">
                <label class="campo__etiqueta" for="alq-item">Máquina alquilada y pedido*</label>
                <select class="campo__control" id="alq-item" name="item_id" required data-filtro="lista" aria-describedby="alq-item-error">
                  <option value="">Elija de la lista…</option>
<?php foreach (alquileres_por_registrar() as $a): ?>
                  <option value="<?= (int) $a['id'] ?>"><?= e('Pedido ' . numero($a['pedido_id']) . ', ' . $a['cliente'] . ': ' . $a['maquina'] . ', ' . fecha($a['fecha_inicio']) . ' a ' . fecha($a['fecha_fin'])) ?></option>
<?php endforeach; ?>
                </select>
                <p class="campo__ayuda">Solo salen los alquileres de pedidos que todavía no están registrados.</p>
                <p class="campo__error" id="alq-item-error"></p>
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
