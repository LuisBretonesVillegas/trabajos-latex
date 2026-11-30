/* =====================================================================
   Hermagas SL · Fichas (1.1 máquina y 2.1 a 2.3 servicios)
   1. Galería de fotos: la miniatura pulsada pasa a ser la foto grande.
   2. Cálculo del importe según la opción elegida y las fechas.
   3. Ficha de máquina: se pinta con los datos de la máquina que indica
      la dirección (maquina.php?maquina=plataforma-de-tijera-12-m-1).
   ===================================================================== */

'use strict';

/* ---------- 1. Galería ---------- */

function prepararGaleria(galeria) {
  const grande = galeria.querySelector('.galeria__principal img');
  const cuenta = galeria.querySelector('.galeria__cuenta');
  const miniaturas = [...galeria.querySelectorAll('.galeria__miniaturas button')];

  miniaturas.forEach((miniatura, posicion) => {
    miniatura.addEventListener('click', () => {
      const foto = miniatura.querySelector('img');
      grande.src = foto.src;
      grande.alt = foto.alt;
      miniaturas.forEach((otra) => otra.setAttribute('aria-current', String(otra === miniatura)));
      if (cuenta) cuenta.textContent = `${posicion + 1} / ${miniaturas.length}`;
    });
  });
}

/* ---------- 2. Importe según opción y fechas ---------- */
/* Cada opción (botón de radio) lleva su precio en data-precio y su unidad
   en data-unidad: «dia» (se multiplica por los días) o «unico».
   El resultado es orientativo: el importe real lo calculará el servidor. */

const UN_DIA = 24 * 60 * 60 * 1000;

function prepararCalculo(formulario) {
  const salidaTexto = formulario.querySelector('[data-total-texto]');
  const salidaImporte = formulario.querySelector('[data-total-importe]');
  const fechas = formulario.querySelector('[data-fechas]');
  const desde = formulario.querySelector('[name="fecha_inicio"]');
  const hasta = formulario.querySelector('[name="fecha_fin"]');

  /* No se puede elegir una fecha pasada, ni un final anterior al principio */
  const hoy = new Date().toISOString().slice(0, 10);
  if (desde) desde.min = hoy;
  if (hasta) hasta.min = hoy;

  function actualizar() {
    const opcion = formulario.querySelector('input[name="opcion"]:checked');
    if (!opcion) return;
    const precio = Number(opcion.dataset.precio);
    const porDias = opcion.dataset.unidad === 'dia';

    /* Las fechas solo se piden (y solo son obligatorias) si se paga por días */
    if (fechas) {
      fechas.hidden = !porDias;
      [desde, hasta].forEach((campo) => { campo.required = porDias; });
    }

    if (!porDias) {
      salidaTexto.textContent = opcion.dataset.texto || '';
      salidaImporte.textContent = t('{precio} IVA incl.', { precio: euros(precio) });
      return;
    }

    if (hasta && desde.value) hasta.min = desde.value;
    const dias = desde.value && hasta.value
      ? Math.round((new Date(hasta.value) - new Date(desde.value)) / UN_DIA) + 1
      : 0;
    if (dias < 1) {
      salidaTexto.textContent = t('Elija las fechas para ver el importe');
      salidaImporte.textContent = '';
      return;
    }
    salidaTexto.textContent = t(dias === 1 ? '1 día {texto}' : '{n} días {texto}', { n: dias, texto: opcion.dataset.texto || '' }).trim();
    salidaImporte.textContent = t('{precio} IVA incl.', { precio: euros(precio * dias) });
  }

  formulario.addEventListener('change', actualizar);
  actualizar();
}

/* ---------- 3. Ficha de máquina ---------- */

function opcionTarjeta(valor, titulo, detalle, precio, unidad, texto, marcada) {
  const tarjeta = crear('label', { class: 'opcion-tarjeta' });
  const radio = crear('input', {
    type: 'radio', name: 'opcion', value: valor,
    'data-precio': String(precio), 'data-unidad': unidad, 'data-texto': texto
  });
  radio.checked = marcada;
  const textos = crear('span');
  textos.append(crear('strong', {}, titulo), crear('small', {}, detalle));
  tarjeta.append(radio, textos);
  return tarjeta;
}

function pintarMaquina() {
  const ficha = document.getElementById('ficha-maquina');
  if (!ficha) return;

  /* El nombre llega por la dirección: se limita a letras, números y guiones
     y se busca entre las máquinas publicadas. Si no existe, se avisa. */
  const pedido = (new URLSearchParams(window.location.search).get('maquina') || '').replace(/[^a-z0-9-]/g, '');
  /* La dirección lleva el número de la máquina al final (dos pueden llamarse igual).
     Se busca por ese número, como hace el servidor (maquina_por_direccion() en
     php/catalogo.php): el nombre de delante cambia con el idioma, y un enlace
     copiado en español tiene que abrir la misma máquina en inglés. */
  const numero = Number((/-(\d+)$/.exec(pedido) || [])[1]);
  const maquina = maquinasPublicadas().find((candidata) => candidata.id === numero);

  if (!maquina) {
    ficha.hidden = true;
    document.getElementById('maquina-no-encontrada').hidden = false;
    return;
  }

  const tipo = TIPOS_MAQUINA[maquina.tipo].singular;
  document.title = `${maquina.nombre} (${MODALIDADES[maquina.modalidad]}) | Hermagas SL`;
  document.getElementById('miga-maquina').textContent = maquina.nombre;
  document.getElementById('maquina-nombre').textContent = maquina.nombre;
  /* Marca y modelo solo si se conocen */
  document.getElementById('maquina-dato').textContent = [tipo, maquina.marca, maquina.modelo, maquina.anio].filter(Boolean).join(', ');
  document.getElementById('maquina-descripcion').textContent = maquina.descripcion;

  const etiquetas = document.getElementById('maquina-etiquetas');
  etiquetas.append(
    crear('span', { class: 'etiqueta etiqueta--marino' }, MODALIDADES[maquina.modalidad]),
    crear('span', { class: 'etiqueta etiqueta--verde' }, ESTADOS_MAQUINA[maquina.estado].largo)
  );

  /* Galería */
  const grande = document.querySelector('#maquina-galeria .galeria__principal img');
  const miniaturas = document.querySelector('#maquina-galeria .galeria__miniaturas');
  grande.src = `img/${maquina.fotos[0]}`;
  grande.alt = maquina.nombre;
  maquina.fotos.forEach((foto, posicion) => {
    const boton = crear('button', { type: 'button', 'aria-current': String(posicion === 0), 'aria-label': t('Ver la foto {n}', { n: posicion + 1 }) });
    boton.append(crear('img', { src: `img/${foto}`, alt: t('{nombre}, foto {n}', { nombre: maquina.nombre, n: posicion + 1 }), width: '960', height: '640', loading: 'lazy' }));
    miniaturas.append(boton);
  });
  document.querySelector('#maquina-galeria .galeria__cuenta').textContent = `1 / ${maquina.fotos.length}`;

  /* Precios y opciones de compra o alquiler */
  const precios = document.getElementById('maquina-precios');
  const opciones = document.getElementById('maquina-opciones');
  const total = document.getElementById('maquina-total');
  const venta = maquina.precio_consultar ? null : maquina.precio_venta;
  const alquiler = maquina.precio_consultar ? null : maquina.precio_alquiler_dia;

  const cajaPrecio = (importe, texto, clase) => {
    const caja = crear('div', { class: `precio ${clase}` });
    caja.append(crear('strong', {}, importe), crear('span', {}, texto));
    return caja;
  };

  if (venta === null && alquiler === null) {
    precios.append(cajaPrecio(t('Precio: consultar'), t('Le preparamos un precio a medida, sin compromiso'), 'precio--alquiler'));
    opciones.hidden = true;
    total.hidden = true;
    document.querySelector('[data-fechas]').hidden = true;
    document.getElementById('maquina-anadir').textContent = t('Añadir a la cesta para pedir presupuesto');
  } else {
    if (venta !== null) {
      precios.append(cajaPrecio(euros(venta), t('Precio de venta, IVA incluido'), ''));
      opciones.append(opcionTarjeta('compra', t('Compra'), euros(venta), venta, 'unico', t('Compra'), alquiler === null));
    }
    if (alquiler !== null) {
      precios.append(cajaPrecio(t('{precio} / día', { precio: euros(alquiler) }), t('Alquiler por día, IVA incluido'), 'precio--alquiler'));
      opciones.append(opcionTarjeta('alquiler', t('Alquiler'), t('{precio} / día', { precio: euros(alquiler) }), alquiler, 'dia', t('de alquiler'), true));
    }
  }

  /* Características: como mucho 5 pares dato-valor */
  const tabla = document.getElementById('maquina-caracteristicas');
  maquina.caracteristicas.slice(0, 5).forEach(([dato, valor]) => {
    const fila = crear('tr');
    fila.append(crear('th', { scope: 'row' }, dato), crear('td', {}, valor));
    tabla.append(fila);
  });

  /* «Preguntar por WhatsApp» lleva ya escrito el nombre de la máquina */
  const mensaje = encodeURIComponent(t('Hola, quería preguntar por la máquina «{nombre}».', { nombre: maquina.nombre }));
  document.getElementById('maquina-whatsapp').href = `https://wa.me/34600000000?text=${mensaje}`;
}

pintarMaquina();
document.querySelectorAll('[data-galeria]').forEach(prepararGaleria);
document.querySelectorAll('form[data-calculo]').forEach(prepararCalculo);
