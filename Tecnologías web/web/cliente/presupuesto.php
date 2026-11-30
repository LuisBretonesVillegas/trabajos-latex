<?php
/* Página: cliente/presupuesto.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => t('Presupuesto de la solicitud n.º 0015 | Hermagas SL'),
  'descripcion' => '',
  'marco'       => 'panel-cliente',
  'pagina'      => 'presupuestos',
  'seccion'     => 'presupuestos',
  'guiones'     => ['datos.js', 'maquinas.php', 'datos-panel.js', 'panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="presupuestos.php"><?= t('Mis presupuestos') ?></a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span><?= t('Solicitud n.º 0015') ?></span></p>
        <div class="panel__cabecera"><h1><?= t('Presupuesto de la solicitud n.º 0015') ?></h1> <span class="etiqueta etiqueta--ambar"><?= t('Pendiente de su respuesta') ?></span></div>
        <p class="panel__entrada"><span class="icono icono-calendario" aria-hidden="true"></span> <?= t('Válido hasta el 30/11/2026. Para María López Ruiz, Construcciones Almanzora SL') ?></p>
        <div class="panel__columnas">
          <div class="panel__apilado">
            <section class="caja" aria-labelledby="t-presupuesto">
              <h2 id="t-presupuesto"><?= t('Su presupuesto') ?></h2>
              <ul class="lineas">
                <li><img src="../img/tijera-12m.jpg" alt="" width="960" height="640"><p><strong><?= t('Plataforma de tijera 12 m') ?></strong><span><?= t('Alquiler, del 10/11 al 14/11/2026 (5 días)') ?></span></p><b>574,75 €</b></li>
                <li><img src="../img/grua-con-operador.jpg" alt="" width="960" height="640"><p><strong><?= t('Elevación con operador') ?></strong><span><?= t('Con operador, del 17/11 al 18/11/2026 (2 días)') ?></span></p><b>774,40 €</b></li>
                <li><img src="../img/grua.jpg" alt="" width="960" height="640"><p><strong><?= t('Grúa autopropulsada 40 t') ?></strong><span><?= t('Alquiler, 1 semana completa, del 17/11 al 24/11/2026') ?></span></p><b>2.662 €</b></li>
              </ul>
              <dl class="datos-lista"><div><dt><span class="icono icono-camion" aria-hidden="true"></span> <?= t('Transporte a la obra') ?></dt><dd class="resumen__incluido"><?= t('Incluido') ?></dd></div></dl>
              <p class="total-caja"><span><b><?= t('Total') ?></b><small><?= t('IVA incluido (3.315 € sin IVA)') ?></small></span> <strong>4.011,15 €</strong></p>
            </section>

            <section class="caja" aria-labelledby="t-mensaje">
              <h2 id="t-mensaje"><?= t('Mensaje de Hermagas') ?></h2>
              <div class="mensaje">
                <span class="mensaje__inicial" aria-hidden="true">H</span>
                <p class="mensaje__texto"><?= t('Hola, María: con la grúa una semana completa le dejamos el total en 4.011,15 €, IVA y transporte incluidos. Si le encaja, acéptelo y le confirmamos las fechas por teléfono.') ?><small><?= t('Administración, 05/11/2026') ?></small></p>
              </div>
            </section>

            <section class="caja" aria-labelledby="t-historial">
              <h2 id="t-historial"><?= t('Historial') ?></h2>
              <ol class="historial">
                <li><span class="icono-marco icono-marco--azul"><span class="icono icono-documento" aria-hidden="true"></span></span><p><strong><?= t('Usted pidió presupuesto') ?></strong><span>03/11/2026</span></p></li>
                <li><span class="icono-marco"><span class="icono icono-flecha" aria-hidden="true"></span></span><p><strong><?= t('Hermagas le envió un presupuesto de 4.253,15 €') ?></strong><span>04/11/2026</span></p></li>
                <li><span class="icono-marco icono-marco--azul"><span class="icono icono-usuario" aria-hidden="true"></span></span><p><strong><?= t('Usted pidió otro') ?></strong><span><?= t('05/11/2026, importe que propone: 3.993 €') ?></span></p></li>
                <li><span class="icono-marco"><span class="icono icono-flecha" aria-hidden="true"></span></span><p><strong><?= t('Hermagas le envió este presupuesto: 4.011,15 €') ?></strong><span>05/11/2026</span></p></li>
              </ol>
            </section>
          </div>

          <div class="panel__apilado">
            <section class="caja" aria-labelledby="t-hacer">
              <h2 id="t-hacer"><?= t('¿Qué quiere hacer?') ?></h2>
              <div class="botones-caja">
                <a class="boton boton--naranja" href="../cesta-datos.php"><?= t('Aceptar presupuesto') ?></a>
                <p class="campo__ayuda"><?= t('Comprobamos que sigue vigente y después le llevamos al pago con tarjeta. Si no paga ahora, queda aceptado y puede pagarlo luego desde aquí.') ?></p>
                <hr class="separador">
                <a class="boton boton--borde" href="#pedir-otro"><?= t('Pedir otro presupuesto') ?></a>
                <a class="enlace-peligro" href="#rechazar"><?= t('Rechazar el presupuesto') ?></a>
              </div>
            </section>

            <form class="caja caja--destacada formulario" id="pedir-otro" action="#" method="post" data-validar
                  data-correcto="<?= t('Petición correcta. Se enviará a Hermagas cuando esté programado el servidor.') ?>">
              <h2><?= t('Pedir otro presupuesto') ?></h2>
              <p class="aviso" role="alert" hidden></p>
              <div class="campo">
                <label class="campo__etiqueta" for="otro-mensaje"><?= t('Qué quiere cambiar*') ?></label>
                <textarea class="campo__control" id="otro-mensaje" name="mensaje" required data-filtro="mensaje" aria-describedby="otro-mensaje-error" rows="3" maxlength="1000" placeholder="<?= t('Ej.: necesito la plataforma dos días más.') ?>"></textarea>
                <p class="campo__error" id="otro-mensaje-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="otro-importe"><?= t('Importe que propone (opcional)') ?></label>
                <input class="campo__control" id="otro-importe" name="importe" type="text" data-filtro="precio" aria-describedby="otro-importe-error" inputmode="decimal" maxlength="12" placeholder="<?= t('Ej.: 3.872') ?>">
                <p class="campo__error" id="otro-importe-error"></p>
              </div>
              <button class="boton boton--ancho" type="submit"><?= t('Enviar petición') ?></button>
              <p class="campo__ayuda"><?= t('Le responderemos con un presupuesto nuevo en esta misma conversación.') ?></p>
            </form>

            <p class="nota nota--azul"><span class="icono icono-candado" aria-hidden="true"></span> <?= t('Solo usted puede aceptar el presupuesto. Hermagas no puede aceptarlo por usted.') ?></p>
          </div>
        </div>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
