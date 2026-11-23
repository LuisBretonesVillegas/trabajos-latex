<?php
/* Marco «panel-cliente» (abajo). Lo incluye php/marcos/abrir.php o cerrar.php.
   Variables: $pagina (ficha de la página) y $base (ruta hasta web/). */
?>
  </div>

<?= script_respuesta($pagina['guiones']) ?>
<?php foreach ($pagina['guiones'] as $guion): ?>
  <script src="<?= $base ?>js/<?= e($guion) ?>"></script>
<?php endforeach; ?>
</body>
</html>
