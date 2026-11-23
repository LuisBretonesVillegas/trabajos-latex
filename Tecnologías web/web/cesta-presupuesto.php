<?php
/* Página: cesta-presupuesto.php
   La cabecera, el menú y el pie salen del marco «sitio» (php/marcos/). */
require __DIR__ . '/php/arranque.php';
$base = '';   // ruta hasta web/ para enlaces, estilos e imágenes

$pagina = [
  'titulo'      => 'Solicitar presupuesto | Hermagas SL',
  'descripcion' => 'Solicite presupuesto de los artículos de su cesta, sin compromiso.',
  'marco'       => 'sitio',
  'pagina'      => 'cesta',
  'seccion'     => '',
  'guiones'     => ['datos.js', 'maquinas.php', 'sitio.js', 'validacion.js'],
];
require RAIZ . '/php/marcos/abrir.php';
?>
  <main class="interior" id="contenido">
    <div class="contenedor">

      <form class="cesta" action="#" method="post" data-validar data-destino="acceso-cesta.php">
        <div class="caja-blanca formulario">
          <div>
            <h1 class="titulo-caja">Solicitar presupuesto</h1>
            <p class="texto-suave">Le enviaremos el presupuesto por correo, sin compromiso. * Campo obligatorio.</p>
          </div>
          <p class="aviso" role="alert" hidden></p>

          <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="pre-nombre">Nombre y apellidos*</label>
                <input class="campo__control" id="pre-nombre" name="nombre_contacto" type="text" required
                       data-filtro="nombre" aria-describedby="pre-nombre-error" maxlength="100" autocomplete="name">
                <p class="campo__error" id="pre-nombre-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="pre-empresa">Empresa</label>
                <input class="campo__control" id="pre-empresa" name="empresa" type="text"
                       data-filtro="razon" aria-describedby="pre-empresa-error" maxlength="150" autocomplete="organization">
                <p class="campo__error" id="pre-empresa-error"></p>
              </div>
          </div>
          <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="pre-telefono">Teléfono*</label>
                <input class="campo__control" id="pre-telefono" name="telefono" type="tel" required
                       data-filtro="telefono" aria-describedby="pre-telefono-error" maxlength="20" inputmode="tel" autocomplete="tel" placeholder="600 12 34 56">
                <p class="campo__error" id="pre-telefono-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="pre-correo">Correo electrónico*</label>
                <input class="campo__control" id="pre-correo" name="email" type="email" required
                       data-filtro="correo" aria-describedby="pre-correo-error" maxlength="120" inputmode="email" autocomplete="email">
                <p class="campo__error" id="pre-correo-error"></p>
              </div>
          </div>
          <div class="formulario__fila">
              <div class="campo">
                <label class="campo__etiqueta" for="pre-municipio">Municipio de la obra</label>
                <input class="campo__control" id="pre-municipio" name="municipio_obra" type="text"
                       data-filtro="texto" aria-describedby="pre-municipio-error" maxlength="80">
                <p class="campo__error" id="pre-municipio-error"></p>
              </div>
              <div class="campo">
                <label class="campo__etiqueta" for="pre-conocio">¿Cómo nos ha conocido?</label>
                <select class="campo__control" id="pre-conocio" name="como_nos_conocio">
                  <option value="">No lo indico</option>
                  <option value="google">Google</option>
                  <option value="recomendacion">Recomendación</option>
                  <option value="otro">Otro</option>
                </select>
              </div>
          </div>
          <div class="campo">
            <label class="campo__etiqueta" for="pre-mensaje">Mensaje</label>
            <textarea class="campo__control" id="pre-mensaje" name="mensaje" maxlength="1000"
                      data-filtro="mensaje" aria-describedby="pre-mensaje-error"
                      placeholder="Ej.: necesitamos la plataforma a primera hora del lunes."></textarea>
            <p class="campo__error" id="pre-mensaje-error"></p>
          </div>
            <div class="campo">
              <label class="opcion">
                <input id="pre-privacidad" name="privacidad" type="checkbox" value="si" required
                       data-filtro="casilla" aria-describedby="pre-privacidad-error">
                <span>He leído y acepto la <a href="legal.php#privacidad">política de privacidad</a>*</span>
              </label>
              <p class="campo__error" id="pre-privacidad-error"></p>
            </div>
          <p class="formulario__legal">Información básica de protección de datos. Responsable: Hermagas SL. Finalidad: responder a su solicitud de presupuesto. Derechos: acceso, rectificación y supresión, como se explica en la política de privacidad.</p>
        </div>

        <aside class="cesta__lateral" aria-label="Resumen de la solicitud">
            <section class="caja-blanca resumen" aria-labelledby="titulo-resumen">
              <h2 id="titulo-resumen">Resumen</h2>
              <dl class="resumen__lineas">
                <div><dt>Plataforma de tijera 12 m</dt><dd>574,75 €</dd></div>
                <div><dt>Elevación con operador</dt><dd>774,40 €</dd></div>
                <div><dt>Transporte a la obra</dt><dd class="resumen__incluido">Incluido</dd></div>
              </dl>
              <p class="resumen__total">Total <strong>1.349,15 €</strong></p>
              <p class="resumen__nota">IVA incluido (1.115 € sin IVA).</p>
            </section>
          <div class="caja-blanca cesta__botones">
            <button class="boton boton--naranja" type="submit">Enviar solicitud de presupuesto</button>
            <p class="compra__pie"><span class="icono icono-correo" aria-hidden="true"></span> Sin compromiso: le respondemos por correo</p>
          </div>
          <a class="enlace-flecha" href="cesta.php"><span class="icono icono-flecha-izq" aria-hidden="true"></span> Atrás</a>
        </aside>
      </form>

    </div>
  </main>
<?php require RAIZ . '/php/marcos/cerrar.php'; ?>
