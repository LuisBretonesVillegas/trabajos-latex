<?php
/* Marco «sitio» (abajo). Lo incluye php/marcos/abrir.php o cerrar.php.
   Variables: $pagina (ficha de la página) y $base (ruta hasta web/). */
?>
  <footer class="pie">
    <div class="contenedor">
      <div class="pie__columnas">
        <div>
          <a class="logo logo--oscuro" href="index.php" aria-label="Hermagas: ir a Inicio">
            <img src="img/marca.svg" alt="" width="45" height="44">
            <span>Hermagas</span>
          </a>
          <p class="pie__lema">Venta, alquiler, transporte y reparación de maquinaria. Todo en una sola empresa.</p>
          <p class="pie__garantia"><span class="icono icono-escudo" aria-hidden="true"></span> Segunda mano revisada en nuestro taller</p>
        </div>
        <div>
          <h2 class="pie__titulo">Contacto</h2>
          <ul class="pie__lista">
            <li><span class="icono icono-telefono" aria-hidden="true"></span> <a href="tel:+34950000000">950 00 00 00</a></li>
            <li><span class="icono icono-mensaje" aria-hidden="true"></span> <a href="https://wa.me/34600000000">WhatsApp: 600 00 00 00</a></li>
            <li><span class="icono icono-correo" aria-hidden="true"></span> <a href="mailto:info@hermagas.es">info@hermagas.es</a></li>
            <li><span class="icono icono-ubicacion" aria-hidden="true"></span> Pol. Ind. La Juaida, Almería</li>
          </ul>
        </div>
        <div>
          <h2 class="pie__titulo">Taller y horario</h2>
          <ul class="pie__lista">
            <li>Lunes a viernes</li>
            <li>8:00 a 14:00 y 16:00 a 18:00</li>
          </ul>
          <a class="pie__mapa" href="contacto.php"><span class="icono icono-ubicacion" aria-hidden="true"></span> Cómo llegar al taller</a>
        </div>
        <nav aria-label="En esta web">
          <h2 class="pie__titulo">En esta web</h2>
          <ul class="pie__lista">
            <li><a href="maquinaria.php">Venta y alquiler de maquinaria</a></li>
            <li><a href="servicios.php">Servicios para maquinaria</a></li>
            <li><a href="contacto.php">Quiénes somos y contacto</a></li>
            <li><a href="mapa-del-sitio.php">Mapa del sitio</a></li>
          </ul>
        </nav>
        <nav aria-label="Información legal">
          <h2 class="pie__titulo">Información legal</h2>
          <ul class="pie__lista pie__legal">
            <li><a href="legal.php#aviso-legal">Aviso legal</a></li>
            <li><a href="legal.php#privacidad">Política de privacidad</a></li>
            <li><a href="legal.php#cookies">Política de cookies</a></li>
            <li><a href="legal.php#condiciones">Condiciones de compra</a></li>
            <li><a href="#aviso-cookies" data-abrir-cookies>Configurar cookies</a></li>
          </ul>
        </nav>
      </div>
      <div class="pie__final">
        <p>© 2026 Hermagas SL, Almería</p>
        <a class="pie__arriba" href="#contenido">Ir arriba <span class="icono icono-arriba" aria-hidden="true"></span></a>
      </div>
    </div>
  </footer>

  <!-- Capa flotante: botón «Ir arriba» (aparece al bajar) -->
  <button class="boton-icono ir-arriba" id="ir-arriba" type="button" aria-label="Ir arriba" hidden>
    <span class="icono icono-arriba" aria-hidden="true"></span>
  </button>

  <!-- Capa del aviso de cookies: primera visita -->
  <div class="cookies" id="aviso-cookies" role="dialog" aria-modal="true" aria-labelledby="cookies-titulo" hidden>
    <div class="contenedor cookies__fila">
      <div>
        <h2 id="cookies-titulo">Uso de cookies</h2>
        <p class="texto-suave">Usamos cookies necesarias para que la web y la cesta funcionen y, si lo acepta, cookies de medición para saber qué páginas se visitan más. <a href="legal.php#cookies">Política de cookies</a></p>
      </div>
      <div class="cookies__botones">
        <button class="boton boton--borde" type="button" data-cookies="necesarias">Solo las necesarias</button>
        <button class="boton" type="button" data-cookies="todas">Aceptar todas</button>
      </div>
    </div>
  </div>

<?= script_respuesta($pagina['guiones']) ?>
<?php foreach ($pagina['guiones'] as $guion): ?>
  <script src="<?= $base ?>js/<?= e($guion) ?>"></script>
<?php endforeach; ?>
</body>
</html>
