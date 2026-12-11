<?php
/* Página: cliente/presupuesto.php?id=15 (1.1 del Cliente registrado)
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/).
   Lo que puede hacer el cliente, como en el diagrama de flujo de 1.1:
     - si Hermagas le ha respondido: aceptar (se comprueba que sigue
       vigente), pedir otro presupuesto o rechazarlo;
     - si ya lo ha aceptado y no lo ha pagado: pagarlo con tarjeta
       (pasarela de pago, php/compra.php). Aceptar y pagar son pasos distintos. */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/cliente.php';
require RAIZ . '/php/compra.php';

$u = requerir_rol('cliente', '../acceso.php');
$id = ctype_digit(parametro('id')) ? (int) parametro('id') : 0;
$p = presupuesto_cliente($u['id'], $id);   // null si no existe o no es suyo
if (!$p) {
  avisar('Ese presupuesto no existe.', 'error');
  redirigir('presupuestos.php');
}
$aqui = 'presupuesto.php?id=' . $p['id'];
$cuenta = consultar_una('SELECT cif FROM clientes WHERE id = ?', [$u['id']]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $accion = campo('accion');
  if (!token_valido()) {
    rechazar($accion, [], [], 'La página ha caducado. Vuelva a intentarlo.');
  } elseif ($accion === 'aceptar') {
    $motivo = aceptar_presupuesto($p);
    avisar($motivo ?: 'Presupuesto aceptado. Ya puede pagarlo con tarjeta.', $motivo ? 'error' : 'correcto', 'pagar');
    redirigir($aqui);
  } elseif ($accion === 'rechazar' && in_array($p['estado'], ['pendiente_cliente', 'pendiente_hermagas'], true)) {
    rechazar_presupuesto($p);
    avisar('Presupuesto rechazado. Gracias por contar con nosotros.');
    redirigir($aqui);
  } elseif ($accion === 'pedir_otro' && in_array($p['estado'], ['pendiente_cliente', 'pendiente_hermagas'], true)) {
    [$datos, $errores] = validar([
      'mensaje' => ['mensaje', 'maximo' => 1000, 'falta' => 'Diga qué quiere cambiar (al menos 10 caracteres).'],
      'importe' => ['precio', 'opcional' => true],
    ]);
    if ($errores) {
      rechazar('pedir_otro', $datos, $errores);
    } else {
      pedir_otro_presupuesto($p, $datos['mensaje'], $datos['importe']);
      avisar('Petición enviada. Le responderemos con un presupuesto nuevo.');
      redirigir($aqui);
    }
  } elseif ($accion === 'pagar' && $p['estado'] === 'aceptado' && !$p['pedido_id']) {
    [$datos, $errores] = validar([
      'nif_cif'               => 'cif',
      'direccion_facturacion' => ['texto', 'maximo' => 200, 'falta' => 'Escriba la dirección de facturación.'],
      'entrega_direccion'     => ['texto', 'maximo' => 200, 'falta' => 'Escriba la dirección de la obra.'],
    ]);
    if ($errores) {
      rechazar('pagar', $datos, $errores);
    } else {
      $referencia = preparar_pago([
        'tipo'           => 'presupuesto',
        'presupuesto_id' => $p['id'],
        'importe'        => (float) $p['importe'],   // el importe ofertado por Hermagas, de la base de datos
        'cliente_id'     => $u['id'],
        'datos'          => ['nombre_contacto' => $p['nombre_contacto'], 'empresa' => $p['empresa'], 'telefono' => $p['telefono'],
                             'email' => $p['email'], 'nif_cif' => $datos['nif_cif'], 'direccion_facturacion' => $datos['direccion_facturacion']],
        'entrega'        => ['entrega' => 'transporte_incluido', 'entrega_direccion' => $datos['entrega_direccion'],
                             'entrega_municipio' => (string) $p['municipio_obra'], 'entrega_cp' => '', 'entrega_provincia' => ''],
      ]);
      redirigir('../pasarela/index.php?referencia=' . urlencode($referencia));
    }
  } else {
    avisar('Esta acción ya no se puede hacer con este presupuesto.', 'error');
    redirigir($aqui);
  }
}

$numero = numero($p['id']);
$abierto = in_array($p['estado'], ['pendiente_cliente', 'pendiente_hermagas'], true);

$pagina = [
  'titulo'      => t('Presupuesto de la solicitud n.º {n} | Hermagas SL', ['n' => $numero]),
  'descripcion' => '',
  'marco'       => 'panel-cliente',
  'pagina'      => 'presupuestos',
  'seccion'     => 'presupuestos',
  'guiones'     => ['panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <p class="panel__migas"><a href="presupuestos.php"><?= t('Mis presupuestos') ?></a> <span class="icono icono-siguiente" aria-hidden="true"></span> <span><?= t('Solicitud n.º {n}', ['n' => $numero]) ?></span></p>
        <div class="panel__cabecera"><h1><?= t('Presupuesto de la solicitud n.º {n}', ['n' => $numero]) ?></h1> <?= etiqueta_cliente($p['estado']) ?></div>
        <p class="panel__entrada"><span class="icono icono-calendario" aria-hidden="true"></span>
<?php if ($p['validez_hasta']): ?>
          <?= e(t('Válido hasta el {fecha}.', ['fecha' => fecha($p['validez_hasta'])])) ?>
<?php else: ?>
          <?= e(t('Solicitado el {fecha}.', ['fecha' => fecha($p['creado_en'])])) ?>
<?php endif; ?>
          <?= e(t('Para {nombre}', ['nombre' => trim($p['nombre_contacto'] . ', ' . $p['empresa'], ', ')])) ?></p>
        <div class="panel__columnas">
          <div class="panel__apilado">
            <section class="caja" aria-labelledby="t-presupuesto">
              <h2 id="t-presupuesto"><?= t('Su presupuesto') ?></h2>
              <ul class="lineas">
<?php foreach ($p['lineas'] as $l): ?>
                <li><img src="../<?= e($l['foto']) ?>" alt="" width="960" height="640"><p><strong><?= e($l['nombre']) ?></strong><span><?= e($l['detalle']) ?></span></p><b><?= $l['importe'] === null ? t('A consultar') : e(euros($l['importe'])) ?></b></li>
<?php endforeach; ?>
              </ul>
              <dl class="datos-lista"><div><dt><span class="icono icono-camion" aria-hidden="true"></span> <?= t('Transporte a la obra') ?></dt><dd class="resumen__incluido"><?= t('Incluido') ?></dd></div></dl>
<?php if ($p['importe'] !== null): ?>
              <p class="total-caja"><span><b><?= t('Total') ?></b><small><?= e(t('IVA incluido ({sin} sin IVA).', ['sin' => euros(round($p['importe'] / 1.21, 2))])) ?></small></span> <strong><?= e(euros($p['importe'])) ?></strong></p>
<?php else: ?>
              <p class="total-caja"><span><b><?= t('Total') ?></b><small><?= t('Hermagas está preparando el presupuesto') ?></small></span> <strong><?= t('Pendiente') ?></strong></p>
<?php endif; ?>
            </section>

<?php if ($p['respuesta']): ?>
            <section class="caja" aria-labelledby="t-mensaje">
              <h2 id="t-mensaje"><?= t('Mensaje de Hermagas') ?></h2>
              <div class="mensaje">
                <span class="mensaje__inicial" aria-hidden="true">H</span>
                <p class="mensaje__texto"><?= e($p['respuesta']) ?></p>
              </div>
            </section>
<?php endif; ?>

            <section class="caja" aria-labelledby="t-historial">
              <h2 id="t-historial"><?= t('Historial') ?></h2>
              <ol class="historial">
                <li><span class="icono-marco icono-marco--azul"><span class="icono icono-documento" aria-hidden="true"></span></span><p><strong><?= t('Usted pidió presupuesto') ?></strong><span><?= e(fecha($p['creado_en'])) ?><?= $p['mensaje'] ? ': ' . e($p['mensaje']) : '' ?></span></p></li>
<?php foreach ($p['mensajes'] as $m): ?>
<?php if ($m['autor'] === 'hermagas'): ?>
                <li><span class="icono-marco"><span class="icono icono-flecha" aria-hidden="true"></span></span><p><strong><?= e(t('Hermagas le envió un presupuesto de {importe}', ['importe' => euros($m['importe_propuesto'])])) ?></strong><span><?= e(fecha($m['creado_en'])) ?></span></p></li>
<?php else: ?>
                <li><span class="icono-marco icono-marco--azul"><span class="icono icono-usuario" aria-hidden="true"></span></span><p><strong><?= t('Usted pidió otro') ?></strong><span><?= e(fecha($m['creado_en'])) ?><?= $m['importe_propuesto'] !== null ? e(', ' . t('importe que propone: {importe}', ['importe' => euros($m['importe_propuesto'])])) : '' ?>: <?= e($m['texto']) ?></span></p></li>
<?php endif; ?>
<?php endforeach; ?>
<?php if ($p['pedido_id']): ?>
                <li><span class="icono-marco icono-marco--verde"><span class="icono icono-check" aria-hidden="true"></span></span><p><strong><?= t('Pagado') ?></strong><span><a href="pedido.php?id=<?= (int) $p['pedido_id'] ?>"><?= e(t('Pedido n.º {n}', ['n' => numero($p['pedido_id'])])) ?></a></span></p></li>
<?php endif; ?>
              </ol>
            </section>
          </div>

          <div class="panel__apilado">
<?php if ($p['estado'] === 'pendiente_cliente'): ?>
            <section class="caja" aria-labelledby="t-hacer">
              <h2 id="t-hacer"><?= t('¿Qué quiere hacer?') ?></h2>
              <form method="post" class="botones-caja" data-formulario="aceptar">
                <?= campo_token() ?>
                <p class="aviso" role="alert" hidden></p>
                <button class="boton boton--naranja" type="submit" name="accion" value="aceptar"><?= t('Aceptar presupuesto') ?></button>
                <p class="campo__ayuda"><?= t('Comprobamos que sigue vigente y después le llevamos al pago con tarjeta. Si no paga ahora, queda aceptado y puede pagarlo luego desde aquí.') ?></p>
                <hr class="separador">
                <button class="boton boton--borde" type="submit" name="accion" value="rechazar"><?= t('Rechazar el presupuesto') ?></button>
              </form>
            </section>
<?php endif; ?>

<?php if ($p['estado'] === 'aceptado' && !$p['pedido_id']): ?>
            <form class="caja caja--destacada formulario" method="post" data-validar data-servidor data-formulario="pagar">
              <?= campo_token() ?>
              <input type="hidden" name="accion" value="pagar">
              <h2><?= t('Pagar el presupuesto') ?></h2>
              <p class="aviso" role="alert" hidden></p>
              <div class="campo">
                <label class="campo__etiqueta" for="pagar-nif"><?= t('NIF o CIF para la factura*') ?></label>
                <input class="campo__control" id="pagar-nif" name="nif_cif" type="text" required data-filtro="cif" aria-describedby="pagar-nif-error" maxlength="15" value="<?= e($cuenta['cif'] ?? '') ?>">
                <p class="campo__error" id="pagar-nif-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="pagar-facturacion"><?= t('Dirección de facturación*') ?></label>
                <input class="campo__control" id="pagar-facturacion" name="direccion_facturacion" type="text" required data-filtro="texto" aria-describedby="pagar-facturacion-error" maxlength="200" data-falta="Escriba la dirección de facturación.">
                <p class="campo__error" id="pagar-facturacion-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="pagar-obra"><?= t('Dirección de la obra*') ?></label>
                <input class="campo__control" id="pagar-obra" name="entrega_direccion" type="text" required data-filtro="texto" aria-describedby="pagar-obra-error" maxlength="200" data-falta="Escriba la dirección de la obra.">
                <p class="campo__ayuda"><?= e(t('Llevamos las máquinas a la obra, en {municipio}. El transporte va incluido.', ['municipio' => $p['municipio_obra'] ?: 'Almería'])) ?></p>
                <p class="campo__error" id="pagar-obra-error"></p>
              </div>
              <button class="boton boton--naranja boton--ancho" type="submit"><?= e(t('Pagar {importe}', ['importe' => euros($p['importe'])])) ?></button>
              <p class="campo__ayuda"><span class="icono icono-candado" aria-hidden="true"></span> <?= t('Pago seguro con tarjeta en la pasarela del banco') ?></p>
            </form>
<?php endif; ?>

<?php if ($abierto): ?>
            <form class="caja caja--destacada formulario" id="pedir-otro" method="post" data-validar data-servidor data-formulario="pedir_otro">
              <?= campo_token() ?>
              <input type="hidden" name="accion" value="pedir_otro">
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
<?php endif; ?>

<?php if ($p['estado'] === 'pendiente_hermagas'): ?>
            <p class="nota nota--azul"><span class="icono icono-reloj" aria-hidden="true"></span> <?= t('Hemos recibido su solicitud y le enviaremos el presupuesto en 24 h laborables.') ?></p>
<?php endif; ?>
            <p class="nota nota--azul"><span class="icono icono-candado" aria-hidden="true"></span> <?= t('Solo usted puede aceptar el presupuesto. Hermagas no puede aceptarlo por usted.') ?></p>
          </div>
        </div>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
