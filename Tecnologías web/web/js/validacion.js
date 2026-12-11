/* =====================================================================
   Hermagas SL · Filtros de los formularios (validación en el cliente)

   Cada campo declara su filtro en el HTML con data-filtro="nombre".
   Un filtro tiene dos partes:
     - limpiar(valor): normaliza lo escrito (espacios, mayúsculas...).
     - validar(valor): devuelve '' si es correcto o el mensaje de error.

   IMPORTANTE: esta validación solo ayuda al usuario (le avisa al momento,
   sin esperar al servidor). No es una medida de seguridad: cualquiera puede
   saltársela desactivando JavaScript. Por eso el servidor repite los
   mismos filtros, con los mismos mensajes, en php/validacion.php.

   Formularios con data-servidor: si todo está bien, se envían de verdad al
   servidor. Si el servidor los rechaza, devuelve los errores en
   window.RESPUESTA_SERVIDOR y el apartado 6 los pone en su sitio.

   Los límites de longitud son los de las columnas de la base de datos
   (HermagasSLTW.sql): razon_social 150, cif 15, contacto 100, telefono 20,
   login 120.
   ===================================================================== */

'use strict';

/* ---------- 1. Funciones de limpieza ---------- */

/* Quita espacios de los extremos y deja uno solo entre palabras */
const limpiarEspacios = (valor) => valor.trim().replace(/\s+/g, ' ');

/* ---------- 2. Comprobación de NIF, NIE y CIF ---------- */

const LETRAS_NIF = 'TRWAGMYFPDXBNJZSQVHLCKE';

/* NIF: 8 cifras y una letra de control (resto de dividir entre 23).
   NIE: igual, cambiando la letra inicial X, Y o Z por 0, 1 o 2. */
function nifCorrecto(valor) {
  const partes = /^([XYZ]?)(\d{7,8})([A-Z])$/.exec(valor);
  if (!partes) return false;
  const [, inicial, cifras, letra] = partes;
  if ((inicial === '') !== (cifras.length === 8)) return false;
  const prefijo = inicial === '' ? '' : String('XYZ'.indexOf(inicial));
  const numero = Number(prefijo + cifras);
  return LETRAS_NIF[numero % 23] === letra;
}

/* CIF: letra de tipo de entidad, 7 cifras y un carácter de control */
function cifCorrecto(valor) {
  const partes = /^([ABCDEFGHJNPQRSUVW])(\d{7})([0-9A-J])$/.exec(valor);
  if (!partes) return false;
  const [, tipo, cifras, control] = partes;

  let suma = 0;
  [...cifras].forEach((cifra, posicion) => {
    let numero = Number(cifra);
    if (posicion % 2 === 0) {            // posiciones impares (1.ª, 3.ª...): se doblan
      numero *= 2;
      if (numero > 9) numero -= 9;       // y se suman sus dos cifras
    }
    suma += numero;
  });
  const digito = (10 - (suma % 10)) % 10;
  const letra = 'JABCDEFGHI'[digito];

  if ('PQRSNW'.includes(tipo)) return control === letra;          // control siempre letra
  if ('ABEH'.includes(tipo)) return control === String(digito);   // control siempre número
  return control === String(digito) || control === letra;
}

/* ---------- 3. Filtros ---------- */

const FILTROS = {
  /* Razón social o nombre: letras, números y la puntuación de un nombre de empresa */
  razon: {
    limpiar: limpiarEspacios,
    validar: (valor) => {
      if (valor.length < 2) return 'Escriba el nombre de la empresa o el suyo.';
      if (valor.length > 150) return 'El nombre no puede tener más de 150 caracteres.';
      if (!/^[\p{L}\p{N} .,&'ºª()/-]+$/u.test(valor)) return 'El nombre solo puede llevar letras, números y los signos . , & - /';
      return '';
    }
  },

  /* CIF o NIF: se quitan espacios, puntos y guiones y se pasa a mayúsculas */
  cif: {
    limpiar: (valor) => valor.toUpperCase().replace(/[\s.-]/g, ''),
    validar: (valor) => {
      if (valor === '') return 'Escriba el CIF de la empresa o su NIF.';
      if (!nifCorrecto(valor) && !cifCorrecto(valor)) {
        return 'El CIF o NIF no es correcto. Revise las cifras y la letra (ejemplo: B04123451).';
      }
      return '';
    }
  },

  /* Persona de contacto: solo letras, espacios, guiones y apóstrofos */
  persona: {
    limpiar: limpiarEspacios,
    validar: (valor) => {
      if (valor.length < 2) return 'Escriba el nombre de la persona de contacto.';
      if (valor.length > 100) return 'El nombre no puede tener más de 100 caracteres.';
      if (!/^[\p{L} .'-]+$/u.test(valor)) return 'El nombre solo puede llevar letras.';
      return '';
    }
  },

  /* Teléfono español: 9 cifras que empiezan por 6, 7, 8 o 9.
     Se admite el prefijo +34 y se guarda agrupado: 600 12 34 56. */
  telefono: {
    limpiar: (valor) => {
      const cifras = valor.replace(/[\s().-]/g, '').replace(/^(\+34|0034)/, '');
      return /^\d{9}$/.test(cifras) ? cifras.replace(/(\d{3})(\d{2})(\d{2})(\d{2})/, '$1 $2 $3 $4') : valor.trim();
    },
    validar: (valor) => {
      if (valor === '') return 'Escriba un teléfono de contacto.';
      if (!/^[6789]\d{2}( \d{2}){3}$/.test(valor)) return 'El teléfono debe tener 9 cifras (ejemplo: 600 12 34 56).';
      return '';
    }
  },

  /* Correo electrónico: sin espacios y en minúsculas */
  correo: {
    limpiar: (valor) => valor.trim().toLowerCase(),
    validar: (valor) => {
      if (valor === '') return 'Escriba su correo electrónico.';
      if (valor.length > 120) return 'El correo no puede tener más de 120 caracteres.';
      if (!/^[a-z0-9._%+-]+@[a-z0-9-]+(\.[a-z0-9-]+)*\.[a-z]{2,}$/.test(valor)) {
        return 'El correo no es correcto (ejemplo: nombre@empresa.es).';
      }
      return '';
    }
  },

  /* Contraseña para entrar: solo se comprueba que no esté vacía.
     No se limpia: los espacios pueden formar parte de la contraseña. */
  clave: {
    limpiar: (valor) => valor,
    validar: (valor) => (valor === '' ? 'Escriba su contraseña.' : '')
  },

  /* Contraseña nueva: de 8 a 72 caracteres (72 es el máximo que usa
     bcrypt), con una letra y un número como mínimo */
  'clave-nueva': {
    limpiar: (valor) => valor,
    validar: (valor) => {
      if (valor.length < 8) return 'La contraseña debe tener 8 caracteres como mínimo.';
      if (valor.length > 72) return 'La contraseña no puede tener más de 72 caracteres.';
      if (!/\p{L}/u.test(valor) || !/\d/.test(valor)) return 'La contraseña debe llevar al menos una letra y un número.';
      return '';
    }
  },

  /* Repetir la contraseña: igual que el campo indicado en data-igual-a */
  repetir: {
    limpiar: (valor) => valor,
    validar: (valor, control) => {
      const original = document.getElementById(control.dataset.igualA);
      if (valor === '') return 'Repita la contraseña.';
      return valor === original.value ? '' : 'Las dos contraseñas no coinciden.';
    }
  },

  /* Texto corto libre (dirección, municipio, origen, destino, empresa...):
     no admite los signos < y >, con los que se escriben las etiquetas HTML */
  texto: {
    limpiar: limpiarEspacios,
    validar: (valor, control) => {
      if (valor.length < 2) return control.dataset.falta || 'Rellene este campo.';
      if (/[<>]/.test(valor)) return 'El texto no puede llevar los signos < y >.';
      return '';
    }
  },

  /* Texto largo (mensaje, avería, indicaciones): se respetan los saltos de línea */
  mensaje: {
    limpiar: (valor) => valor.trim(),
    validar: (valor, control) => {
      if (valor.length < 10) return control.dataset.falta || 'Escriba al menos 10 caracteres.';
      if (/[<>]/.test(valor)) return 'El texto no puede llevar los signos < y >.';
      return '';
    }
  },

  /* Nombre y apellidos de una persona */
  nombre: {
    limpiar: limpiarEspacios,
    validar: (valor) => {
      if (valor.length < 2) return 'Escriba su nombre y apellidos.';
      if (!/^[\p{L} .'-]+$/u.test(valor)) return 'El nombre solo puede llevar letras.';
      return '';
    }
  },

  /* Código postal español: 5 cifras, de 01000 a 52999 */
  cp: {
    limpiar: (valor) => valor.replace(/\s/g, ''),
    validar: (valor) => {
      if (!/^(0[1-9]|[1-4]\d|5[0-2])\d{3}$/.test(valor)) return 'El código postal debe tener 5 cifras (ejemplo: 04007).';
      return '';
    }
  },

  /* Fecha: no puede ser pasada ni anterior a la del campo de data-desde */
  fecha: {
    limpiar: (valor) => valor,
    validar: (valor, control) => {
      if (!/^\d{4}-\d{2}-\d{2}$/.test(valor) || Number.isNaN(Date.parse(valor))) return 'Elija una fecha.';
      if (valor < new Date().toISOString().slice(0, 10)) return 'La fecha no puede ser anterior a hoy.';
      /* Límites, iguales que en php/validacion.php: como mucho dentro de dos
         años, y un alquiler de un año como mucho */
      const dentroDeDosAnios = new Date();
      dentroDeDosAnios.setFullYear(dentroDeDosAnios.getFullYear() + 2);
      if (valor > dentroDeDosAnios.toISOString().slice(0, 10)) return 'La fecha no puede ser dentro de más de dos años.';
      const desde = control.dataset.desde ? document.getElementById(control.dataset.desde).value : '';
      if (desde && valor < desde) return 'La fecha final no puede ser anterior a la inicial.';
      if (desde && Date.parse(valor) - Date.parse(desde) > 365 * 24 * 60 * 60 * 1000) {
        return 'Un alquiler no puede durar más de un año. Para más tiempo, pida presupuesto.';
      }
      return '';
    }
  },

  /* Importe en euros: admite «18029», «18.029» y «114,95» y lo deja como
     número con punto decimal (114.95), que es como lo guarda la base de datos */
  precio: {
    limpiar: (valor) => {
      let numero = valor.replace(/[\s€]/g, '');
      if (/^\d{1,3}(\.\d{3})+(,\d+)?$/.test(numero)) numero = numero.replace(/\./g, '');   // puntos de millar
      return numero.replace(',', '.');
    },
    validar: (valor) => {
      if (!/^\d{1,8}(\.\d{1,2})?$/.test(valor)) return 'Escriba un importe con dos decimales como mucho (ejemplo: 114,95).';
      return '';
    }
  },

  /* Año de la máquina: entre 1950 y el año que viene */
  anio: {
    limpiar: (valor) => valor.trim(),
    validar: (valor) => {
      const maximo = new Date().getFullYear() + 1;
      if (!/^\d{4}$/.test(valor) || Number(valor) < 1950 || Number(valor) > maximo) return t('Escriba un año entre 1950 y {maximo}.', { maximo });
      return '';
    }
  },

  /* Usuario del panel de administración */
  usuario: {
    limpiar: (valor) => valor.trim(),
    validar: (valor) => (/^[\w.@-]{3,120}$/.test(valor) ? '' : 'Escriba su usuario (sin espacios).')
  },

  /* Fotos: como mucho las que indique data-maximo, JPG o PNG, de hasta 5 MB.
     Aquí solo se mira lo que dice el navegador; el servidor comprobará el
     contenido real del fichero antes de guardarlo. */
  fotos: {
    limpiar: (valor) => valor,
    validar: (valor, control) => {
      const ficheros = [...control.files];
      const maximo = Number(control.dataset.maximo || 8);
      if (ficheros.length > maximo) return t('Puede subir {maximo} fotos como mucho.', { maximo });
      if (ficheros.some((fichero) => !['image/jpeg', 'image/png'].includes(fichero.type))) return 'Las fotos tienen que ser JPG o PNG.';
      if (ficheros.some((fichero) => fichero.size > 5 * 1024 * 1024)) return 'Cada foto puede pesar 5 MB como mucho.';
      return '';
    }
  },

  /* Fecha de un registro del panel (un alquiler ya pasado, por ejemplo):
     basta con que sea una fecha, aunque sea anterior a hoy */
  'fecha-cualquiera': {
    limpiar: (valor) => valor,
    validar: (valor) => (/^\d{4}-\d{2}-\d{2}$/.test(valor) && !Number.isNaN(Date.parse(valor)) ? '' : 'Elija una fecha.')
  },

  /* Tarjeta de la pasarela de pago: de 13 a 19 cifras y la última de
     control (algoritmo de Luhn), como en php/compra.php */
  tarjeta: {
    limpiar: (valor) => valor.replace(/[\s-]/g, ''),
    validar: (valor) => {
      if (valor === '') return 'Escriba el número de la tarjeta.';
      if (!/^\d{13,19}$/.test(valor)) return 'El número de la tarjeta tiene de 13 a 19 cifras.';
      let suma = 0;
      [...valor].reverse().forEach((letra, posicion) => {
        let cifra = Number(letra);
        if (posicion % 2 === 1) {   // una de cada dos, empezando por la penúltima, se dobla
          cifra *= 2;
          if (cifra > 9) cifra -= 9;
        }
        suma += cifra;
      });
      return suma % 10 === 0 ? '' : 'El número de la tarjeta no es correcto. Revise las cifras.';
    }
  },

  /* Caducidad MM/AA: vale hasta el último día de ese mes */
  caducidad: {
    limpiar: (valor) => valor.replace(/\s/g, ''),
    validar: (valor) => {
      const partes = /^(0[1-9]|1[0-2])\/(\d{2})$/.exec(valor);
      if (!partes) return 'Escriba la caducidad como en la tarjeta (ejemplo: 12/28).';
      const hoy = new Date();
      const actual = `${hoy.getFullYear()}-${String(hoy.getMonth() + 1).padStart(2, '0')}`;
      return `20${partes[2]}-${partes[1]}` < actual ? 'La tarjeta está caducada.' : '';
    }
  },

  cvv: {
    limpiar: (valor) => valor.trim(),
    validar: (valor) => (/^\d{3,4}$/.test(valor) ? '' : 'El CVV son las 3 cifras del dorso de la tarjeta.')
  },

  /* Lista desplegable: hay que elegir una opción */
  lista: {
    limpiar: (valor) => valor,
    validar: (valor) => (valor === '' ? 'Elija una opción.' : '')
  },

  /* Casilla obligatoria (política de privacidad) */
  casilla: {
    limpiar: (valor) => valor,
    validar: (valor, control) => (control.checked ? '' : 'Debe aceptar la política de privacidad para continuar.')
  }
};

/* ---------- 4. Aplicar un filtro a un campo y enseñar el resultado ---------- */

function comprobarCampo(control) {
  const filtro = FILTROS[control.dataset.filtro];
  /* Una casilla no tiene texto que limpiar, y el navegador no deja escribir
     en un campo de ficheros */
  if (control.type !== 'checkbox' && control.type !== 'file') control.value = filtro.limpiar(control.value);

  /* No se comprueba un campo que está oculto (por ejemplo, las fechas cuando
     se elige «Compra») ni uno opcional que se ha dejado vacío */
  const oculto = control.closest('[hidden]') !== null;
  const opcionalVacio = !control.required && control.type !== 'checkbox' && control.value === '';
  const mensaje = oculto || opcionalVacio ? '' : filtro.validar(control.value, control);

  const campo = control.closest('.campo');
  const hueco = document.getElementById(`${control.id}-error`);
  campo.classList.toggle('campo--error', mensaje !== '');
  campo.classList.toggle('campo--correcto', mensaje === '' && control.type !== 'checkbox');
  control.setAttribute('aria-invalid', String(mensaje !== ''));
  /* Los mensajes de FILTROS están en español; t() los pone en el idioma de
     la página (js/textos.php). textContent: nunca se interpreta como HTML. */
  hueco.textContent = t(mensaje);
  return mensaje === '';
}

/* Fuerza de la contraseña, de 0 a 4: longitud y variedad de caracteres */
function fuerzaClave(valor) {
  if (valor.length < 8) return valor === '' ? 0 : 1;
  let puntos = 1;
  if (/\p{Ll}/u.test(valor) && /\p{Lu}/u.test(valor)) puntos += 1;
  if (/\d/.test(valor) && /[^\p{L}\d]/u.test(valor)) puntos += 1;
  if (valor.length >= 12) puntos += 1;
  return puntos;
}

/* ---------- 5. Preparar cada formulario ---------- */

document.querySelectorAll('form[data-validar]').forEach((formulario) => {
  const controles = [...formulario.querySelectorAll('[data-filtro]')];
  const aviso = formulario.querySelector('.aviso');

  /* novalidate: se apagan los globos del navegador para dar mensajes
     propios, en el mismo sitio y con el mismo estilo en todos */
  formulario.noValidate = true;

  controles.forEach((control) => {
    /* Al salir del campo se limpia y se comprueba */
    control.addEventListener('blur', () => comprobarCampo(control));
    /* Si ya estaba en rojo, se vuelve a comprobar mientras se corrige */
    control.addEventListener('input', () => {
      if (control.getAttribute('aria-invalid') === 'true') comprobarCampo(control);
    });
    if (control.type === 'checkbox') control.addEventListener('change', () => comprobarCampo(control));
  });

  /* Medidor de fuerza de la contraseña nueva */
  const medidor = formulario.querySelector('.fuerza');
  if (medidor) {
    const clave = formulario.querySelector('[data-filtro="clave-nueva"]');
    clave.addEventListener('input', () => { medidor.dataset.nivel = String(fuerzaClave(clave.value)); });
  }

  formulario.addEventListener('submit', (evento) => {
    /* Todavía no hay servidor: el formulario nunca se envía */
    evento.preventDefault();

    const incorrectos = controles.filter((control) => !comprobarCampo(control));

    /* El aviso vuelve a entrar con su animación en cada envío, aunque ya se viera */
    const mostrarAviso = () => {
      aviso.hidden = true;
      void aviso.offsetWidth;   // fuerza al navegador a «olvidar» la animación anterior
      aviso.hidden = false;
    };

    if (incorrectos.length > 0) {
      aviso.classList.add('aviso--error');
      aviso.textContent = incorrectos.length === 1
        ? t('Hay 1 campo por corregir.')
        : t('Hay {n} campos por corregir.', { n: incorrectos.length });
      mostrarAviso();
      /* Cada campo mal rellenado da una sacudida corta para que se vea dónde está */
      incorrectos.forEach((control) => {
        const campo = control.closest('.campo');
        if (!campo) return;
        campo.classList.remove('campo--sacudir');
        void campo.offsetWidth;
        campo.classList.add('campo--sacudir');
        campo.addEventListener('animationend', () => campo.classList.remove('campo--sacudir'), { once: true });
      });
      incorrectos[0].focus();   // el foco va al primer campo con error
      return;
    }

    /* Con todo correcto, el botón pasa a «cargando» mientras se envía */
    const boton = evento.submitter || formulario.querySelector('[type="submit"]');
    if (boton) boton.setAttribute('aria-busy', 'true');

    /* Formulario conectado al servidor: se envía de verdad. submit() no
       vuelve a lanzar este evento, así que no se repite la comprobación.
       Si el botón pulsado tiene nombre (p. ej. «accion»), se añade su valor,
       que submit() no envía por sí solo. */
    if ('servidor' in formulario.dataset) {
      if (boton && boton.name) {
        const oculto = Object.assign(document.createElement('input'), { type: 'hidden', name: boton.name, value: boton.value });
        formulario.append(oculto);
      }
      formulario.submit();
      return;
    }

    /* Formularios que todavía no tienen servidor: espera corta simulada */
    setTimeout(() => {
      /* Si el formulario indica la página siguiente (data-destino) se pasa a
         ella; si no, se enseña el aviso de correcto. Es solo navegación: los
         datos no se guardan hasta que haya servidor. */
      if (formulario.dataset.destino) {
        window.location.href = formulario.dataset.destino;
        return;
      }
      if (boton) boton.removeAttribute('aria-busy');
      aviso.classList.remove('aviso--error');
      aviso.textContent = formulario.dataset.correcto;
      mostrarAviso();
    }, 600);
  });
});

/* ---------- 6. Respuesta del servidor ----------
   Si el servidor ha rechazado un formulario (o deja un aviso tras redirigir,
   como «Cuenta creada»), php/respuesta.php lo deja en window.RESPUESTA_SERVIDOR:
     { formulario, valores: {campo: valor}, errores: {campo: mensaje}, aviso, tipo }
   Se rellenan los campos, se marcan los errores y se enseña el aviso. */

function aplicarRespuestaServidor(respuesta) {
  const formulario = document.querySelector(`form[data-formulario="${respuesta.formulario}"]`)
    || document.querySelector('form[data-validar]');

  if (formulario) {
    Object.entries(respuesta.valores || {}).forEach(([nombre, valor]) => {
      const control = formulario.elements[nombre];
      if (!control || control.type === 'password' || control.type === 'hidden') return;
      if (control.type === 'checkbox') control.checked = valor !== '';
      else control.value = valor;
    });
    Object.entries(respuesta.errores || {}).forEach(([nombre, mensaje]) => {
      const control = formulario.elements[nombre];
      if (!control || !control.id) return;
      const campo = control.closest('.campo');
      const hueco = document.getElementById(`${control.id}-error`);
      if (campo) campo.classList.add('campo--error');
      control.setAttribute('aria-invalid', 'true');
      if (hueco) hueco.textContent = mensaje;
    });
  }

  if (!respuesta.aviso) return;
  /* El aviso va en el del formulario; si la página no tiene formulario
     (p. ej. «Ha cerrado la sesión» en el panel), se crea uno arriba del contenido */
  let aviso = formulario && formulario.querySelector('.aviso');
  if (!aviso) {
    aviso = Object.assign(document.createElement('p'), { className: 'aviso aviso--suelto' });
    aviso.setAttribute('role', 'alert');
    /* Dentro del contenedor de la página, para que quede alineado con el contenido */
    const principal = document.querySelector('main .contenedor') || document.querySelector('main') || document.body;
    principal.prepend(aviso);
  }
  aviso.classList.toggle('aviso--error', respuesta.tipo === 'error');
  aviso.textContent = respuesta.aviso;
  aviso.hidden = false;

  const primerError = formulario && formulario.querySelector('[aria-invalid="true"]');
  if (primerError) primerError.focus();
}

if (window.RESPUESTA_SERVIDOR) aplicarRespuestaServidor(window.RESPUESTA_SERVIDOR);
