<?php
/* Página: maquinaria.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Venta y alquiler de maquinaria en Almería | Hermagas SL',
  'descripcion' => 'Catálogo de maquinaria de Hermagas: plataformas elevadoras, manipuladores telescópicos, grúas y vehículos de transporte, en venta y en alquiler, con precios con IVA incluido.',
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
        <nav aria-label="Ruta de navegación">
          <ol class="migas">
            <li><a href="index.php">Inicio</a></li>
            <li aria-hidden="true"><span class="icono icono-siguiente"></span></li>
            <li aria-current="page">Venta y alquiler de maquinaria</li>
          </ol>
        </nav>
        <h1>Venta y alquiler de maquinaria</h1>
        <p>Toda nuestra maquinaria se revisa en el taller antes de venderla o alquilarla.</p>
      </div>
    </section>

    <div class="catalogo">
      <div class="contenedor catalogo__columnas">

        <!-- Filtros: columna fija en escritorio y capa lateral en móvil -->
        <form class="filtros" id="filtros" aria-labelledby="titulo-filtros">
          <div class="filtros__cabecera">
            <h2 id="titulo-filtros"><span class="icono icono-filtros" aria-hidden="true"></span> Filtros</h2>
            <button class="boton-icono filtros__cerrar" id="cerrar-filtros" type="button" aria-label="Cerrar los filtros">
              <span class="icono icono-cerrar" aria-hidden="true"></span>
            </button>
          </div>
          <fieldset class="filtros__grupo">
            <legend>Modalidad</legend>
            <label class="opcion"><input type="radio" name="modalidad" value="todas" checked> <span>Todas</span></label>
            <label class="opcion"><input type="radio" name="modalidad" value="venta"> <span>Venta</span></label>
            <label class="opcion"><input type="radio" name="modalidad" value="alquiler"> <span>Alquiler</span></label>
          </fieldset>
          <fieldset class="filtros__grupo">
            <legend>Tipo de máquina</legend>
            <label class="opcion"><input type="checkbox" name="tipo" value="plataforma_elevadora"> <span>Plataformas elevadoras</span> <span class="opcion__cuenta" data-recuento="tipo:plataforma_elevadora"></span></label>
            <label class="opcion"><input type="checkbox" name="tipo" value="manipulador_telescopico"> <span>Manipuladores telescópicos</span> <span class="opcion__cuenta" data-recuento="tipo:manipulador_telescopico"></span></label>
            <label class="opcion"><input type="checkbox" name="tipo" value="grua"> <span>Grúas</span> <span class="opcion__cuenta" data-recuento="tipo:grua"></span></label>
            <label class="opcion"><input type="checkbox" name="tipo" value="vehiculo_transporte"> <span>Vehículos de transporte</span> <span class="opcion__cuenta" data-recuento="tipo:vehiculo_transporte"></span></label>
          </fieldset>
          <fieldset class="filtros__grupo">
            <legend>Estado</legend>
            <label class="opcion"><input type="checkbox" name="estado" value="nueva"> <span>Nueva</span> <span class="opcion__cuenta" data-recuento="estado:nueva"></span></label>
            <label class="opcion"><input type="checkbox" name="estado" value="segunda_mano_revisada"> <span>Segunda mano revisada</span> <span class="opcion__cuenta" data-recuento="estado:segunda_mano_revisada"></span></label>
          </fieldset>
          <div class="filtros__botones">
            <button class="boton filtros__ver" id="ver-resultados" type="button">Ver máquinas</button>
            <button class="boton boton--borde" id="limpiar" type="button">Limpiar filtros</button>
          </div>
        </form>

        <section aria-labelledby="titulo-resultados">
          <h2 class="solo-lectores" id="titulo-resultados">Máquinas</h2>
          <div class="catalogo__barra">
            <button class="boton boton--borde catalogo__abrir-filtros" id="abrir-filtros" type="button" aria-controls="filtros" aria-expanded="false">
              <span class="icono icono-filtros" aria-hidden="true"></span> Filtros
            </button>
            <!-- aria-live: el lector de pantalla anuncia el número de resultados al filtrar -->
            <p class="catalogo__cuenta" id="cuenta" aria-live="polite"></p>
            <div class="pastillas" id="pastillas"></div>
            <label class="catalogo__ordenar">Ordenar por:
              <select id="orden">
                <option value="recientes">Más recientes</option>
                <option value="precio-menor">Precio: de menor a mayor</option>
                <option value="precio-mayor">Precio: de mayor a menor</option>
                <option value="nombre">Nombre</option>
              </select>
            </label>
          </div>

          <div class="rejilla rejilla--3" id="resultados"></div>

          <div class="catalogo__vacio" id="sin-resultados" hidden>
            <p>No hay máquinas con esos filtros. Pruebe a quitar alguno o <a href="https://wa.me/34600000000">pregúntenos por WhatsApp</a>: quizá la tengamos en el taller.</p>
            <button class="boton" id="limpiar-vacio" type="button">Limpiar filtros</button>
          </div>

          <nav class="paginacion" id="paginacion" aria-label="Páginas de resultados"></nav>
          <noscript><p>Para ver el catálogo active JavaScript en su navegador o llámenos al <a href="tel:+34950000000">950 00 00 00</a>.</p></noscript>
        </section>

      </div>
    </div>

  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
