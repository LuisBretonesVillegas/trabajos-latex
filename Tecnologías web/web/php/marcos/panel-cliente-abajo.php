<?php
/* Marco «panel-cliente» (abajo). Lo incluye php/marcos/abrir.php o cerrar.php.
   Variables: $pagina (ficha de la página) y $base (ruta hasta web/). */
?>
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
