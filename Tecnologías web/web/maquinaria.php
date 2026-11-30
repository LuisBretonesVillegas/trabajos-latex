<?php
/* Página: maquinaria.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => t('Venta y alquiler de maquinaria en Almería | Hermagas SL'),
  'descripcion' => t('Catálogo de maquinaria de Hermagas: plataformas elevadoras, manipuladores telescópicos, grúas y vehículos de transporte, en venta y en alquiler, con precios con IVA incluido.'),
  'marco'       => 'sitio',
  'pagina'      => 'maquinaria',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js', 'catalogo.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main id="contenido">

    <section class="titular">
      <div class="contenedor">
        <nav aria-label="<?= t('Ruta de navegación') ?>">
          <ol class="migas">
            <li><a href="index.php"><?= t('Inicio') ?></a></li>
            <li aria-hidden="true"><span class="icono icono-siguiente"></span></li>
            <li aria-current="page"><?= t('Venta y alquiler de maquinaria') ?></li>
          </ol>
        </nav>
        <h1><?= t('Venta y alquiler de maquinaria') ?></h1>
        <p><?= t('Toda nuestra maquinaria se revisa en el taller antes de venderla o alquilarla.') ?></p>
      </div>
    </section>

    <div class="catalogo">
      <div class="contenedor catalogo__columnas">

        <!-- Filtros: columna fija en escritorio y capa lateral en móvil -->
        <form class="filtros" id="filtros" aria-labelledby="titulo-filtros">
          <div class="filtros__cabecera">
            <h2 id="titulo-filtros"><span class="icono icono-filtros" aria-hidden="true"></span> <?= t('Filtros') ?></h2>
            <button class="boton-icono filtros__cerrar" id="cerrar-filtros" type="button" aria-label="<?= t('Cerrar los filtros') ?>">
              <span class="icono icono-cerrar" aria-hidden="true"></span>
            </button>
          </div>
          <fieldset class="filtros__grupo">
            <legend><?= t('Modalidad') ?></legend>
            <label class="opcion"><input type="radio" name="modalidad" value="todas" checked> <span><?= t('Todas') ?></span></label>
            <label class="opcion"><input type="radio" name="modalidad" value="venta"> <span><?= t('Venta') ?></span></label>
            <label class="opcion"><input type="radio" name="modalidad" value="alquiler"> <span><?= t('Alquiler') ?></span></label>
          </fieldset>
          <fieldset class="filtros__grupo">
            <legend><?= t('Tipo de máquina') ?></legend>
            <label class="opcion"><input type="checkbox" name="tipo" value="plataforma_elevadora"> <span><?= t('Plataformas elevadoras') ?></span> <span class="opcion__cuenta" data-recuento="tipo:plataforma_elevadora"></span></label>
            <label class="opcion"><input type="checkbox" name="tipo" value="manipulador_telescopico"> <span><?= t('Manipuladores telescópicos') ?></span> <span class="opcion__cuenta" data-recuento="tipo:manipulador_telescopico"></span></label>
            <label class="opcion"><input type="checkbox" name="tipo" value="grua"> <span><?= t('Grúas') ?></span> <span class="opcion__cuenta" data-recuento="tipo:grua"></span></label>
            <label class="opcion"><input type="checkbox" name="tipo" value="vehiculo_transporte"> <span><?= t('Vehículos de transporte') ?></span> <span class="opcion__cuenta" data-recuento="tipo:vehiculo_transporte"></span></label>
          </fieldset>
          <fieldset class="filtros__grupo">
            <legend><?= t('Estado') ?></legend>
            <label class="opcion"><input type="checkbox" name="estado" value="nueva"> <span><?= t('Nueva') ?></span> <span class="opcion__cuenta" data-recuento="estado:nueva"></span></label>
            <label class="opcion"><input type="checkbox" name="estado" value="segunda_mano_revisada"> <span><?= t('Segunda mano revisada') ?></span> <span class="opcion__cuenta" data-recuento="estado:segunda_mano_revisada"></span></label>
          </fieldset>
          <div class="filtros__botones">
            <button class="boton filtros__ver" id="ver-resultados" type="button"><?= t('Ver máquinas') ?></button>
            <button class="boton boton--borde" id="limpiar" type="button"><?= t('Limpiar filtros') ?></button>
          </div>
        </form>

        <section aria-labelledby="titulo-resultados">
          <h2 class="solo-lectores" id="titulo-resultados"><?= t('Máquinas') ?></h2>
          <div class="catalogo__barra">
            <button class="boton boton--borde catalogo__abrir-filtros" id="abrir-filtros" type="button" aria-controls="filtros" aria-expanded="false">
              <span class="icono icono-filtros" aria-hidden="true"></span> <?= t('Filtros') ?>
            </button>
            <!-- aria-live: el lector de pantalla anuncia el número de resultados al filtrar -->
            <p class="catalogo__cuenta" id="cuenta" aria-live="polite"></p>
            <div class="pastillas" id="pastillas"></div>
            <label class="catalogo__ordenar"><?= t('Ordenar por:') ?>
              <select id="orden">
                <option value="recientes"><?= t('Más recientes') ?></option>
                <option value="precio-menor"><?= t('Precio: de menor a mayor') ?></option>
                <option value="precio-mayor"><?= t('Precio: de mayor a menor') ?></option>
                <option value="nombre"><?= t('Nombre') ?></option>
              </select>
            </label>
          </div>

          <div class="rejilla rejilla--3" id="resultados"></div>

          <div class="catalogo__vacio" id="sin-resultados" hidden>
            <p><?= t('No hay máquinas con esos filtros. Pruebe a quitar alguno o') ?> <a href="https://wa.me/34600000000"><?= t('pregúntenos por WhatsApp') ?></a><?= t(': quizá la tengamos en el taller.') ?></p>
            <button class="boton" id="limpiar-vacio" type="button"><?= t('Limpiar filtros') ?></button>
          </div>

          <nav class="paginacion" id="paginacion" aria-label="<?= t('Páginas de resultados') ?>"></nav>
          <noscript><p><?= t('Para ver el catálogo active JavaScript en su navegador o llámenos al') ?> <a href="tel:+34950000000">950 00 00 00</a>.</p></noscript>
        </section>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
