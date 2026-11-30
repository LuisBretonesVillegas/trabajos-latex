<?php
/* Página: cliente/cuenta.php
   La cabecera, el menú y el pie salen del marco «panel-cliente» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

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
          <form class="caja formulario" action="#" method="post" data-validar data-correcto="<?= t('Datos correctos. Se guardarán cuando esté programado el servidor.') ?>">
            <h2><?= t('Mis datos') ?></h2>
            <p class="aviso" role="alert" hidden></p>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="cu-razon"><?= t('Razón social o nombre*') ?></label>
                <input class="campo__control" id="cu-razon" name="razon_social" type="text" required data-filtro="razon" aria-describedby="cu-razon-error" maxlength="150" value="Construcciones Almanzora SL">
                <p class="campo__error" id="cu-razon-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="cu-cif"><?= t('CIF o NIF*') ?></label>
                <input class="campo__control" id="cu-cif" name="cif" type="text" required data-filtro="cif" aria-describedby="cu-cif-error" maxlength="15" value="B04123451">
                <p class="campo__error" id="cu-cif-error"></p>
              </div>
            </div>
            <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="cu-contacto"><?= t('Persona de contacto*') ?></label>
                <input class="campo__control" id="cu-contacto" name="contacto" type="text" required data-filtro="persona" aria-describedby="cu-contacto-error" maxlength="100" value="María López Ruiz">
                <p class="campo__error" id="cu-contacto-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="cu-telefono"><?= t('Teléfono*') ?></label>
                <input class="campo__control" id="cu-telefono" name="telefono" type="tel" required data-filtro="telefono" aria-describedby="cu-telefono-error" maxlength="20" inputmode="tel" value="600 12 34 56">
                <p class="campo__error" id="cu-telefono-error"></p>
              </div>
            </div>
              <div class="campo">
                <label class="campo__etiqueta" for="cu-correo"><?= t('Correo electrónico*') ?></label>
                <input class="campo__control" id="cu-correo" name="login" type="email" required data-filtro="correo" aria-describedby="cu-correo-error" maxlength="120" value="maria@almanzora.es">
                <p class="campo__ayuda"><?= t('Es también su usuario para entrar.') ?></p>
                <p class="campo__error" id="cu-correo-error"></p>
              </div>
            <button class="boton boton--naranja" type="submit"><?= t('Guardar mis datos') ?></button>
          </form>

          <form class="caja formulario" action="#" method="post" data-validar data-correcto="<?= t('Contraseña correcta. Se cambiará cuando esté programado el servidor.') ?>">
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
