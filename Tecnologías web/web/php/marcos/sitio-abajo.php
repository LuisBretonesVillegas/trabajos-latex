<?php
/* Marco «sitio» (abajo). Lo incluye php/marcos/abrir.php o cerrar.php.
   Variables: $pagina (ficha de la página) y $base (ruta hasta web/). */
?>
  <footer class="pie">
    <div class="contenedor">
      <div class="pie__columnas">
        <div>
          <a class="logo logo--oscuro" href="index.php" aria-label="<?= t('Hermagas: ir a Inicio') ?>">
            <img src="img/marca.svg" alt="" width="45" height="44">
            <span>Hermagas</span>
          </a>
          <p class="pie__lema"><?= t('Venta, alquiler, transporte y reparación de maquinaria. Todo en una sola empresa.') ?></p>
          <p class="pie__garantia"><span class="icono icono-escudo" aria-hidden="true"></span> <?= t('Segunda mano revisada en nuestro taller') ?></p>
        </div>
        <div>
          <h2 class="pie__titulo"><?= t('Contacto') ?></h2>
          <ul class="pie__lista">
            <li><span class="icono icono-telefono" aria-hidden="true"></span> <a href="tel:+34950000000">950 00 00 00</a></li>
            <li><span class="icono icono-mensaje" aria-hidden="true"></span> <a href="https://wa.me/34600000000">WhatsApp: 600 00 00 00</a></li>
            <li><span class="icono icono-correo" aria-hidden="true"></span> <a href="mailto:info@hermagas.es">info@hermagas.es</a></li>
            <li><span class="icono icono-ubicacion" aria-hidden="true"></span> Pol. Ind. La Juaida, Almería</li>
          </ul>
        </div>
        <div>
          <h2 class="pie__titulo"><?= t('Taller y horario') ?></h2>
          <ul class="pie__lista">
            <li><?= t('Lunes a viernes') ?></li>
            <li><?= t('8:00 a 14:00 y 16:00 a 18:00') ?></li>
          </ul>
          <a class="pie__mapa" href="contacto.php"><span class="icono icono-ubicacion" aria-hidden="true"></span> <?= t('Cómo llegar al taller') ?></a>
        </div>
        <nav aria-label="<?= t('En esta web') ?>">
          <h2 class="pie__titulo"><?= t('En esta web') ?></h2>
          <ul class="pie__lista">
            <li><a href="maquinaria.php"><?= t('Venta y alquiler de maquinaria') ?></a></li>
            <li><a href="servicios.php"><?= t('Servicios para maquinaria') ?></a></li>
            <li><a href="contacto.php"><?= t('Quiénes somos y contacto') ?></a></li>
            <li><a href="mapa-del-sitio.php"><?= t('Mapa del sitio') ?></a></li>
          </ul>
        </nav>
        <nav aria-label="<?= t('Información legal') ?>">
          <h2 class="pie__titulo"><?= t('Información legal') ?></h2>
          <ul class="pie__lista pie__legal">
            <li><a href="legal.php#aviso-legal"><?= t('Aviso legal') ?></a></li>
            <li><a href="legal.php#privacidad"><?= t('Política de privacidad') ?></a></li>
            <li><a href="legal.php#cookies"><?= t('Política de cookies') ?></a></li>
            <li><a href="legal.php#condiciones"><?= t('Condiciones de compra') ?></a></li>
            <li><a href="#aviso-cookies" data-abrir-cookies><?= t('Configurar cookies') ?></a></li>
          </ul>
        </nav>
      </div>
      <div class="pie__final">
        <p>© 2026 Hermagas SL, Almería</p>
        <a class="pie__arriba" href="#contenido"><?= t('Ir arriba') ?> <span class="icono icono-arriba" aria-hidden="true"></span></a>
      </div>
    </div>
  </footer>

  <!-- Capa flotante: botón «Ir arriba» (aparece al bajar) -->
  <button class="boton-icono ir-arriba" id="ir-arriba" type="button" aria-label="<?= t('Ir arriba') ?>" hidden>
    <span class="icono icono-arriba" aria-hidden="true"></span>
  </button>

  <!-- Capa del aviso de cookies: primera visita -->
  <div class="cookies" id="aviso-cookies" role="dialog" aria-modal="true" aria-labelledby="cookies-titulo" hidden>
    <div class="contenedor cookies__fila">
      <div>
        <h2 id="cookies-titulo"><?= t('Uso de cookies') ?></h2>
        <p class="texto-suave"><?= t('Usamos cookies necesarias para que la web y la cesta funcionen y, si lo acepta, cookies de medición para saber qué páginas se visitan más.') ?> <a href="legal.php#cookies"><?= t('Política de cookies') ?></a></p>
      </div>
      <div class="cookies__botones">
        <?= selector_idioma($base, 'boton boton--borde') ?>
        <button class="boton boton--borde" type="button" data-cookies="necesarias"><?= t('Solo las necesarias') ?></button>
        <button class="boton" type="button" data-cookies="todas"><?= t('Aceptar todas') ?></button>
      </div>
    </div>
  </div>

<?= script_respuesta($pagina['guiones']) ?>
  <!-- Primero js/textos.php (idioma y traducciones). Los guiones PHP reciben el idioma de la
       página en la dirección, para que salgan en el mismo idioma que ella (php/idioma.php). -->
  <script src="<?= $base ?>js/textos.php?idioma=<?= idioma() ?>"></script>
<?php foreach ($pagina['guiones'] as $guion): ?>
  <script src="<?= $base ?>js/<?= e($guion) ?><?= str_ends_with($guion, '.php') ? '?idioma=' . idioma() : '' ?>"></script>
<?php endforeach; ?>
</body>
</html>
