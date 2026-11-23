<?php
/* Página: admin/acceso.php
   La cabecera, el menú y el pie salen del marco «suelta» (php/marcos/). */
require __DIR__ . '/../php/arranque.php';
$base = '../';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Acceso a la administración | Hermagas SL',
  'descripcion' => 'Acceso al panel de administración de Hermagas SL.',
  'marco'       => 'suelta',
  'pagina'      => 'acceso-admin',
  'seccion'     => '',
  'guiones'     => ['validacion.js'],
];
if (usuario() && usuario()['rol'] === 'administrador') redirigir(direccion_vuelta('index.php'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!token_valido()) {
    rechazar('', [], [], 'La página ha caducado. Vuelva a intentarlo.');
  } else {
    procesar_entrar_admin('index.php');       // si entra, redirige y no sigue
  }
}

require RAIZ . '/php/marcos/abrir.php';
?>
  <main class="acceso" id="contenido">
    <div class="acceso__columnas acceso__columnas--una">
      <section class="acceso__caja" aria-labelledby="titulo-entrar">
        <header>
          <a class="logo" href="../index.php" aria-label="Hermagas: ir a la web">
            <img src="../img/marca.svg" alt="" width="45" height="44">
            <span>Hermagas</span>
          </a>
          <h1 id="titulo-entrar">Panel de administración</h1>
          <p class="texto-suave">Solo para el personal de Hermagas</p>
        </header>
        <form class="formulario" method="post" data-validar data-servidor data-formulario="entrar">
          <?= campo_token() ?>
          <input type="hidden" name="formulario" value="entrar">
          <input type="hidden" name="volver" value="<?= e($_GET['volver'] ?? '') ?>">
          <p class="aviso" role="alert" hidden></p>
          <div class="campo">
            <label class="campo__etiqueta" for="admin-usuario">Usuario*</label>
            <input class="campo__control" id="admin-usuario" name="login" type="text" autocomplete="username" maxlength="120" required
                   data-filtro="usuario" aria-describedby="admin-usuario-error">
            <p class="campo__error" id="admin-usuario-error"></p>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="admin-clave">Contraseña*</label>
            <input class="campo__control" id="admin-clave" name="password" type="password" autocomplete="current-password" maxlength="72" required
                   data-filtro="clave" aria-describedby="admin-clave-error">
            <p class="campo__error" id="admin-clave-error"></p>
          </div>
          <button class="boton boton--ancho" type="submit">Entrar</button>
        </form>
        <div class="acceso__enlaces">
          <a class="enlace-flecha" href="../index.php"><span class="icono icono-flecha-izq" aria-hidden="true"></span> Volver a la web</a>
        </div>
      </section>
    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
