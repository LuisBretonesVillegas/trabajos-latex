<?php
/* Página: acceso-cesta.php
   La cabecera, el menú y el pie salen del marco «suelta» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => t('Acceso de clientes para enviar su solicitud | Hermagas SL'),
  'descripcion' => t('Entre en su área de cliente de Hermagas o cree una cuenta para pedir presupuesto y seguir sus pedidos y alquileres.'),
  'marco'       => 'suelta',
  'pagina'      => '',
  'seccion'     => '',
  'guiones'     => ['validacion.js'],
];
/* Ya ha entrado: no tiene sentido enseñarle el acceso */
if (usuario() && usuario()['rol'] === 'cliente') redirigir(direccion_vuelta('cesta-presupuesto.php'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!token_valido()) {
    rechazar('', [], [], 'La página ha caducado. Vuelva a intentarlo.');
  } elseif (campo('formulario') === 'entrar') {
    procesar_entrar_cliente('cesta-presupuesto.php');      // si entra, redirige y no sigue
  } elseif (campo('formulario') === 'crear') {
    procesar_registro('cesta-presupuesto.php');
  }
}

require RAIZ . '/php/marcos/abrir.php';
?>
  <main class="acceso" id="contenido">
    <div class="acceso__columnas">

      <p class="nota nota--azul acceso__aviso"><span class="icono icono-aviso" aria-hidden="true"></span> <?= t('Para enviar su solicitud de presupuesto entre en su cuenta o cree una. Así podrá seguir el presupuesto, aceptarlo y pagarlo desde «Mis presupuestos». Su cesta no se pierde.') ?></p>


      <!-- Entrar con una cuenta que ya existe -->
      <section class="acceso__caja" aria-labelledby="titulo-entrar">
        <header>
          <a class="logo" href="index.php" aria-label="<?= t('Hermagas: ir a Inicio') ?>">
            <img src="img/marca.svg" alt="" width="45" height="44">
            <span>Hermagas</span>
          </a>
          <h1 id="titulo-entrar"><?= t('Acceso de clientes') ?></h1>
          <p class="texto-suave"><?= t('Para seguir sus presupuestos, pedidos y alquileres') ?></p>
        </header>

        <!-- data-validar: js/validacion.js comprueba cada campo en el navegador (data-filtro).
             data-servidor: si todo está bien, se envía a esta misma página; PHP lo vuelve
             a comprobar (php/usuarios.php) y, si es correcto, abre la sesión. -->
        <form class="formulario" method="post" data-validar data-servidor data-formulario="entrar">
          <?= campo_token() ?>
          <input type="hidden" name="formulario" value="entrar">
          <input type="hidden" name="volver" value="<?= e($_GET['volver'] ?? '') ?>">
          <p class="aviso" role="alert" hidden></p>

          <div class="campo">
            <label class="campo__etiqueta" for="entrar-correo"><?= t('Correo electrónico*') ?></label>
            <input class="campo__control" id="entrar-correo" name="login" type="email" inputmode="email"
                   autocomplete="username" maxlength="120" required
                   data-filtro="correo" aria-describedby="entrar-correo-error">
            <p class="campo__error" id="entrar-correo-error"></p>
          </div>

          <div class="campo">
            <label class="campo__etiqueta" for="entrar-clave"><?= t('Contraseña*') ?></label>
            <input class="campo__control" id="entrar-clave" name="password" type="password"
                   autocomplete="current-password" maxlength="72" required
                   data-filtro="clave" aria-describedby="entrar-clave-error">
            <p class="campo__error" id="entrar-clave-error"></p>
          </div>

          <button class="boton boton--ancho" type="submit"><?= t('Entrar') ?></button>
        </form>

        <div class="acceso__enlaces">
          <a class="enlace-flecha" href="proximamente.php?pagina=recuperar"><?= t('¿Ha olvidado la contraseña?') ?></a>
          <a class="enlace-flecha" href="cesta-presupuesto.php"><span class="icono icono-flecha-izq" aria-hidden="true"></span> <?= t('Volver a la solicitud') ?></a>
        </div>
      </section>

      <!-- Crear una cuenta nueva -->
      <section class="acceso__caja" aria-labelledby="titulo-crear">
        <header>
          <h2 id="titulo-crear"><?= t('Crear una cuenta') ?></h2>
          <p class="texto-suave"><?= t('Solo lo necesario para preparar su presupuesto') ?></p>
        </header>

        <form class="formulario" method="post" data-validar data-servidor data-formulario="crear">
          <?= campo_token() ?>
          <?= campo_trampa() ?>
          <input type="hidden" name="formulario" value="crear">
          <input type="hidden" name="volver" value="<?= e($_GET['volver'] ?? '') ?>">
          <p class="aviso" role="alert" hidden></p>

          <div class="formulario__fila">
            <div class="campo">
              <label class="campo__etiqueta" for="crear-razon"><?= t('Razón social o nombre*') ?></label>
              <input class="campo__control" id="crear-razon" name="razon_social" type="text"
                     autocomplete="organization" maxlength="150" required
                     data-filtro="razon" aria-describedby="crear-razon-error">
              <p class="campo__error" id="crear-razon-error"></p>
            </div>
            <div class="campo">
              <label class="campo__etiqueta" for="crear-cif"><?= t('CIF o NIF*') ?></label>
              <input class="campo__control" id="crear-cif" name="cif" type="text"
                     autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="15" required
                     placeholder="B04123451" data-filtro="cif" aria-describedby="crear-cif-error">
              <p class="campo__error" id="crear-cif-error"></p>
            </div>
          </div>

          <div class="formulario__fila">
            <div class="campo">
              <label class="campo__etiqueta" for="crear-contacto"><?= t('Persona de contacto*') ?></label>
              <input class="campo__control" id="crear-contacto" name="contacto" type="text"
                     autocomplete="name" maxlength="100" required
                     data-filtro="persona" aria-describedby="crear-contacto-error">
              <p class="campo__error" id="crear-contacto-error"></p>
            </div>
            <div class="campo">
              <label class="campo__etiqueta" for="crear-telefono"><?= t('Teléfono*') ?></label>
              <input class="campo__control" id="crear-telefono" name="telefono" type="tel" inputmode="tel"
                     autocomplete="tel" maxlength="20" required
                     placeholder="600 12 34 56" data-filtro="telefono" aria-describedby="crear-telefono-error">
              <p class="campo__error" id="crear-telefono-error"></p>
            </div>
          </div>

          <div class="campo">
            <label class="campo__etiqueta" for="crear-correo"><?= t('Correo electrónico*') ?></label>
            <input class="campo__control" id="crear-correo" name="login" type="email" inputmode="email"
                   autocomplete="email" maxlength="120" required
                   data-filtro="correo" aria-describedby="crear-correo-error">
            <p class="campo__error" id="crear-correo-error"></p>
          </div>

          <div class="formulario__fila">
            <div class="campo">
              <label class="campo__etiqueta" for="crear-clave"><?= t('Contraseña*') ?></label>
              <input class="campo__control" id="crear-clave" name="password" type="password"
                     autocomplete="new-password" minlength="8" maxlength="72" required
                     data-filtro="clave-nueva" aria-describedby="crear-clave-ayuda crear-clave-error">
              <div class="fuerza" data-nivel="0" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
              <p class="campo__ayuda" id="crear-clave-ayuda"><?= t('8 caracteres como mínimo, con letras y números.') ?></p>
              <p class="campo__error" id="crear-clave-error"></p>
            </div>
            <div class="campo">
              <label class="campo__etiqueta" for="crear-repetir"><?= t('Repetir la contraseña*') ?></label>
              <input class="campo__control" id="crear-repetir" name="password_repetida" type="password"
                     autocomplete="new-password" maxlength="72" required
                     data-filtro="repetir" data-igual-a="crear-clave" aria-describedby="crear-repetir-error">
              <p class="campo__error" id="crear-repetir-error"></p>
            </div>
          </div>

          <div class="campo">
            <label class="opcion">
              <input id="crear-privacidad" name="privacidad" type="checkbox" value="si" required
                     data-filtro="casilla" aria-describedby="crear-privacidad-error">
              <span><?= t('He leído y acepto la') ?> <a href="legal.php"><?= t('política de privacidad') ?></a>*</span>
            </label>
            <p class="campo__error" id="crear-privacidad-error"></p>
          </div>

          <button class="boton boton--naranja boton--ancho" type="submit"><?= t('Crear cuenta') ?></button>
        </form>
      </section>

    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
