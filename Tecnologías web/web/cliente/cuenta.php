<?php
/* Página: cliente/cuenta.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes
require RAIZ . '/php/panel.php';   // login_ocupado()

/* Dos formularios: «Mis datos» (data-formulario="datos") y «Cambiar la
   contraseña» (data-formulario="clave"). Cada uno se valida y se guarda
   por separado. */
$yo = requerir_rol('cliente', '../acceso.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $formulario = campo('formulario');
  if (!token_valido()) {
    rechazar($formulario, [], [], 'La página ha caducado. Vuelva a intentarlo.');
  } elseif ($formulario === 'datos') {
    [$d, $errores] = validar(['razon_social' => 'razon', 'cif' => 'cif', 'contacto' => 'persona', 'telefono' => 'telefono', 'login' => 'correo']);
    if (!isset($errores['login']) && login_ocupado($d['login'], $yo['id'])) $errores['login'] = 'Ya hay una cuenta con este correo.';
    if (!isset($errores['cif']) && consultar_una('SELECT id FROM clientes WHERE cif = ? AND id <> ?', [$d['cif'], $yo['id']])) {
      $errores['cif'] = 'Ya hay un cliente con este CIF o NIF.';
    }
    if ($errores) {
      rechazar('datos', $d, $errores);
    } else {
      en_transaccion(function () use ($d, $yo) {
        ejecutar('UPDATE usuarios SET login = ? WHERE id = ?', [$d['login'], $yo['id']]);
        ejecutar('UPDATE clientes SET razon_social = ?, cif = ?, contacto = ?, telefono = ? WHERE id = ?',
                 [$d['razon_social'], $d['cif'], $d['contacto'], $d['telefono'], $yo['id']]);
      });
      /* La cabecera del panel enseña el nombre y el correo de la sesión */
      $_SESSION['usuario']['login'] = $d['login'];
      $_SESSION['usuario']['nombre'] = $d['contacto'];
      avisar('Datos guardados.', 'correcto', 'datos');
      redirigir('cuenta.php');
    }
  } elseif ($formulario === 'clave') {
    [$d, $errores] = validar([
      'password_actual'   => 'clave',
      'password'          => 'clave-nueva',
      'password_repetida' => ['repetir', 'igual_a' => 'password'],
    ]);
    $hash = consultar_una('SELECT password_hash FROM usuarios WHERE id = ?', [$yo['id']])['password_hash'];
    if (!isset($errores['password_actual']) && !password_verify($d['password_actual'], $hash)) {
      $errores['password_actual'] = 'La contraseña actual no es correcta.';
    }
    if ($errores) {
      rechazar('clave', [], $errores);
    } else {
      ejecutar('UPDATE usuarios SET password_hash = ? WHERE id = ?', [password_hash($d['password'], PASSWORD_DEFAULT), $yo['id']]);
      session_regenerate_id(true);   // sesión nueva con la contraseña nueva
      avisar('Contraseña cambiada.', 'correcto', 'clave');
      redirigir('cuenta.php');
    }
  }
}
$c = consultar_una('SELECT c.razon_social, c.cif, c.contacto, c.telefono, u.login FROM clientes c JOIN usuarios u ON u.id = c.id WHERE c.id = ?', [$yo['id']]);

$pagina = [
  'titulo'      => t('Mi cuenta: datos y contraseña | Hermagas SL'),
  'descripcion' => '',
  'marco'       => 'panel-cliente',
  'pagina'      => 'cuenta',
  'seccion'     => 'cuenta',
  'guiones'     => ['panel.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
    <main class="panel__contenido" id="contenido">
        <div class="panel__cabecera"><h1><?= t('Mi cuenta') ?></h1></div>
        <p class="panel__entrada"><?= t('Sus datos de contacto y su contraseña.') ?></p>
        <div class="panel__columnas panel__columnas--igualar">
          <form class="caja formulario" method="post" data-validar data-servidor data-formulario="datos">
            <?= campo_token() ?>
            <input type="hidden" name="formulario" value="datos">
            <h2><?= t('Mis datos') ?></h2>
            <p class="aviso" role="alert" hidden></p>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="cu-razon"><?= t('Razón social o nombre*') ?></label>
                <input class="campo__control" id="cu-razon" name="razon_social" type="text" required data-filtro="razon" aria-describedby="cu-razon-error" maxlength="150" value="<?= e($c['razon_social']) ?>">
                <p class="campo__error" id="cu-razon-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="cu-cif"><?= t('CIF o NIF*') ?></label>
                <input class="campo__control" id="cu-cif" name="cif" type="text" required data-filtro="cif" aria-describedby="cu-cif-error" maxlength="15" value="<?= e($c['cif']) ?>">
                <p class="campo__error" id="cu-cif-error"></p>
              </div>
            </div>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="cu-contacto"><?= t('Persona de contacto*') ?></label>
                <input class="campo__control" id="cu-contacto" name="contacto" type="text" required data-filtro="persona" aria-describedby="cu-contacto-error" maxlength="100" value="<?= e($c['contacto']) ?>">
                <p class="campo__error" id="cu-contacto-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="cu-telefono"><?= t('Teléfono*') ?></label>
                <input class="campo__control" id="cu-telefono" name="telefono" type="tel" required data-filtro="telefono" aria-describedby="cu-telefono-error" maxlength="20" inputmode="tel" value="<?= e($c['telefono']) ?>">
                <p class="campo__error" id="cu-telefono-error"></p>
              </div>
            </div>
              <div class="campo">
                <label class="campo__etiqueta" for="cu-correo"><?= t('Correo electrónico*') ?></label>
                <input class="campo__control" id="cu-correo" name="login" type="email" required data-filtro="correo" aria-describedby="cu-correo-error" maxlength="120" value="<?= e($c['login']) ?>">
                <p class="campo__ayuda"><?= t('Es también su usuario para entrar.') ?></p>
                <p class="campo__error" id="cu-correo-error"></p>
              </div>
            <button class="boton boton--naranja" type="submit"><?= t('Guardar mis datos') ?></button>
          </form>

          <form class="caja formulario" method="post" data-validar data-servidor data-formulario="clave">
            <?= campo_token() ?>
            <input type="hidden" name="formulario" value="clave">
            <h2><?= t('Cambiar la contraseña') ?></h2>
            <p class="aviso" role="alert" hidden></p>
              <div class="campo">
                <label class="campo__etiqueta" for="cu-actual"><?= t('Contraseña actual*') ?></label>
                <input class="campo__control" id="cu-actual" name="password_actual" type="password" required data-filtro="clave" aria-describedby="cu-actual-error" autocomplete="current-password" maxlength="72">
                <p class="campo__error" id="cu-actual-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="cu-nueva"><?= t('Contraseña nueva*') ?></label>
                <input class="campo__control" id="cu-nueva" name="password" type="password" autocomplete="new-password" maxlength="72" required
                       data-filtro="clave-nueva" aria-describedby="cu-nueva-ayuda cu-nueva-error">
                <div class="fuerza" data-nivel="0" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
                <p class="campo__ayuda" id="cu-nueva-ayuda"><?= t('8 caracteres como mínimo, con letras y números.') ?></p>
                <p class="campo__error" id="cu-nueva-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="cu-repetir"><?= t('Repetir la contraseña nueva*') ?></label>
                <input class="campo__control" id="cu-repetir" name="password_repetida" type="password" required data-filtro="repetir" aria-describedby="cu-repetir-error" autocomplete="new-password" maxlength="72" data-igual-a="cu-nueva">
                <p class="campo__error" id="cu-repetir-error"></p>
              </div>
            <button class="boton" type="submit"><?= t('Cambiar la contraseña') ?></button>
          </form>
        </div>
    </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
