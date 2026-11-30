<?php
/* Página: cesta-presupuesto.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

/* Para pedir presupuesto hay que tener cuenta (decisión del 08/11/2026).
   Si no ha entrado como cliente, va al acceso desde la cesta, que le
   devuelve aquí al entrar o al crear la cuenta. La cesta no se pierde. */
$u = usuario();
if (!$u || $u['rol'] !== 'cliente') redirigir('acceso-cesta.php');

require __DIR__ . '/php/catalogo.php';
$lineas = cesta_lineas(idioma());
if (!$lineas) {
  avisar('Su cesta está vacía: añada algo antes de pedir presupuesto.', 'error');
  redirigir('cesta.php');
}

/* Datos del cliente para dejar el formulario ya relleno */
$cliente = consultar_una(
  'SELECT c.razon_social, c.contacto, c.telefono, c.como_nos_conocio, u.login
     FROM clientes c JOIN usuarios u ON u.id = c.id WHERE c.id = ?', [$u['id']]);

const COMO_NOS_CONOCIO = ['google', 'recomendacion', 'otro'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!token_valido() || es_robot()) {   // es_robot(): campo trampa relleno (php/sesion.php)
    rechazar('presupuesto', [], [], 'La página ha caducado. Vuelva a intentarlo.');
  } else {
    [$datos, $errores] = validar([
      'nombre_contacto' => 'nombre',
      'empresa'         => ['razon', 'opcional' => true],
      'telefono'        => 'telefono',
      'email'           => 'correo',
      'municipio_obra'  => ['texto', 'opcional' => true],
      'mensaje'         => ['mensaje', 'opcional' => true],
      'privacidad'      => 'casilla',
    ]);
    /* Longitudes de las columnas de la tabla datos y presupuestos */
    if (!isset($errores['nombre_contacto']) && mb_strlen($datos['nombre_contacto']) > 100) $errores['nombre_contacto'] = 'El nombre no puede tener más de 100 caracteres.';
    if (!isset($errores['municipio_obra']) && mb_strlen($datos['municipio_obra']) > 80) $errores['municipio_obra'] = 'El municipio no puede tener más de 80 caracteres.';
    if (!isset($errores['mensaje']) && mb_strlen($datos['mensaje']) > 1000) $errores['mensaje'] = 'El mensaje no puede tener más de 1000 caracteres.';
    $conocio = campo('como_nos_conocio');
    if (!in_array($conocio, COMO_NOS_CONOCIO, true)) $conocio = '';   // solo valores de la lista

    if ($errores) {
      rechazar('presupuesto', $datos, $errores);
    } else {
      /* Todo o nada: la solicitud (datos), su parte de presupuesto y un
         artículo por cada línea de la cesta, con el precio de ahora */
      $id = en_transaccion(function (PDO $pdo) use ($datos, $lineas, $u) {
        ejecutar(
          "INSERT INTO datos (tipo, cliente_id, estado, nombre_contacto, empresa, telefono, email, municipio_obra)
           VALUES ('presupuesto', ?, 'pendiente_hermagas', ?, ?, ?, ?, ?)",
          [$u['id'], $datos['nombre_contacto'], $datos['empresa'] ?: null, $datos['telefono'], $datos['email'], $datos['municipio_obra'] ?: null]);
        $id = (int) $pdo->lastInsertId();
        ejecutar('INSERT INTO presupuestos (id, mensaje) VALUES (?, ?)', [$id, $datos['mensaje'] ?: null]);
        foreach ($lineas as $l) {
          ejecutar(
            'INSERT INTO datos_items (dato_id, maquina_id, servicio_id, tarifa_id, fecha_inicio, fecha_fin, origen, destino, detalle, importe_linea)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$id, $l['maquina_id'], $l['servicio_id'], $l['tarifa_id'], $l['fecha_inicio'], $l['fecha_fin'],
             $l['origen'], $l['destino'], $l['detalle'], $l['importe']]);
        }
        return $id;
      });
      /* «¿Cómo nos ha conocido?» se guarda en el cliente, solo si no lo había dicho */
      if ($conocio !== '' && empty($cliente['como_nos_conocio'])) {
        ejecutar('UPDATE clientes SET como_nos_conocio = ? WHERE id = ?', [$conocio, $u['id']]);
      }
      cesta_vaciar();
      $_SESSION['ultima_solicitud'] = $id;   // para enseñar el número en la página siguiente
      redirigir('cesta-solicitud.php');
    }
  }
}

$total = cesta_total($lineas);
$consultar = cesta_hay_consultar($lineas);

$pagina = [
  'titulo'      => t('Solicitar presupuesto | Hermagas SL'),
  'descripcion' => t('Solicite presupuesto de los artículos de su cesta, sin compromiso.'),
  'marco'       => 'sitio',
  'pagina'      => 'cesta',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main class="interior" id="contenido">
    <div class="contenedor">

      <!-- data-servidor: si todo está bien en el navegador, se envía a esta misma
           página; PHP lo vuelve a comprobar y guarda la solicitud. -->
      <form class="cesta" method="post" data-validar data-servidor data-formulario="presupuesto">
        <?= campo_token() ?>
        <?= campo_trampa() ?>
        <div class="caja-blanca formulario">
          <div>
            <h1 class="titulo-caja"><?= t('Solicitar presupuesto') ?></h1>
            <p class="texto-suave"><?= t('Le enviaremos el presupuesto por correo, sin compromiso. * Campo obligatorio.') ?></p>
          </div>
          <p class="aviso" role="alert" hidden></p>

          <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="pre-nombre"><?= t('Nombre y apellidos*') ?></label>
                <input class="campo__control" id="pre-nombre" name="nombre_contacto" value="<?= e($cliente['contacto']) ?>" type="text" required
                       data-filtro="nombre" aria-describedby="pre-nombre-error" maxlength="100" autocomplete="name">
                <p class="campo__error" id="pre-nombre-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="pre-empresa"><?= t('Empresa') ?></label>
                <input class="campo__control" id="pre-empresa" name="empresa" value="<?= e($cliente['razon_social']) ?>" type="text"
                       data-filtro="razon" aria-describedby="pre-empresa-error" maxlength="150" autocomplete="organization">
                <p class="campo__error" id="pre-empresa-error"></p>
              </div>
          </div>
          <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="pre-telefono"><?= t('Teléfono*') ?></label>
                <input class="campo__control" id="pre-telefono" name="telefono" value="<?= e($cliente['telefono']) ?>" type="tel" required
                       data-filtro="telefono" aria-describedby="pre-telefono-error" maxlength="20" inputmode="tel" autocomplete="tel" placeholder="600 12 34 56">
                <p class="campo__error" id="pre-telefono-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="pre-correo"><?= t('Correo electrónico*') ?></label>
                <input class="campo__control" id="pre-correo" name="email" value="<?= e($cliente['login']) ?>" type="email" required
                       data-filtro="correo" aria-describedby="pre-correo-error" maxlength="120" inputmode="email" autocomplete="email">
                <p class="campo__error" id="pre-correo-error"></p>
              </div>
          </div>
          <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="pre-municipio"><?= t('Municipio de la obra') ?></label>
                <input class="campo__control" id="pre-municipio" name="municipio_obra" type="text"
                       data-filtro="texto" aria-describedby="pre-municipio-error" maxlength="80">
                <p class="campo__error" id="pre-municipio-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="pre-conocio"><?= t('¿Cómo nos ha conocido?') ?></label>
                <select class="campo__control" id="pre-conocio" name="como_nos_conocio">
                  <option value=""><?= t('No lo indico') ?></option>
                  <option value="google"><?= t('Google') ?></option>
                  <option value="recomendacion"><?= t('Recomendación') ?></option>
                  <option value="otro"><?= t('Otro') ?></option>
                </select>
              </div>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="pre-mensaje"><?= t('Mensaje') ?></label>
            <textarea class="campo__control" id="pre-mensaje" name="mensaje" maxlength="1000"
                      data-filtro="mensaje" aria-describedby="pre-mensaje-error"
                      placeholder="<?= t('Ej.: necesitamos la plataforma a primera hora del lunes.') ?>"></textarea>
            <p class="campo__error" id="pre-mensaje-error"></p>
          </div>
            <div class="campo">
              <label class="opcion">
                <input id="pre-privacidad" name="privacidad" type="checkbox" value="si" required
                       data-filtro="casilla" aria-describedby="pre-privacidad-error">
                <span><?= t('He leído y acepto la') ?> <a href="legal.php#privacidad"><?= t('política de privacidad') ?></a>*</span>
              </label>
              <p class="campo__error" id="pre-privacidad-error"></p>
            </div>
          <p class="formulario__legal"><?= t('Información básica de protección de datos. Responsable: Hermagas SL. Finalidad: responder a su solicitud de presupuesto. Derechos: acceso, rectificación y supresión, como se explica en la política de privacidad.') ?></p>
        </div>

        <aside class="cesta__lateral" aria-label="<?= t('Resumen de la solicitud') ?>">
            <section class="caja-blanca resumen" aria-labelledby="titulo-resumen">
              <h2 id="titulo-resumen"><?= t('Resumen') ?></h2>
              <dl class="resumen__lineas">
<?php foreach ($lineas as $l): ?>
                <div><dt><?= e($l['nombre']) ?></dt><dd<?= $l['importe'] === null ? ' class="resumen__consultar"' : '' ?>><?= $l['importe'] === null ? t('A consultar') : euros($l['importe']) ?></dd></div>
<?php endforeach; ?>
                <div><dt><?= t('Transporte a la obra') ?></dt><dd class="resumen__incluido"><?= t('Incluido') ?></dd></div>
              </dl>
              <p class="resumen__total"><?= t('Total') ?> <strong><?= euros($total) ?></strong></p>
              <p class="resumen__nota"><?= t($consultar ? 'IVA incluido. Los artículos a consultar se añadirán en el presupuesto.' : 'IVA incluido.') ?></p>
            </section>
          <div class="caja-blanca cesta__botones">
            <button class="boton boton--naranja" type="submit"><?= t('Enviar solicitud de presupuesto') ?></button>
            <p class="compra__pie"><span class="icono icono-correo" aria-hidden="true"></span> <?= t('Sin compromiso: le respondemos por correo') ?></p>
          </div>
          <a class="enlace-flecha" href="cesta.php"><span class="icono icono-flecha-izq" aria-hidden="true"></span> <?= t('Atrás') ?></a>
        </aside>
      </form>

    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
