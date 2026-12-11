<?php
/* =====================================================================
   Hermagas SL · Filtros de los formularios en el SERVIDOR
   Son los mismos filtros que js/validacion.js, con los mismos mensajes.
   El navegador los aplica para avisar al momento; el servidor los repite
   porque cualquiera puede desactivar el JavaScript o enviar la petición
   con otro programa. Lo que guarda la base de datos solo pasa por aquí.

   Uso:
       [$datos, $errores] = validar([
         'login'    => 'correo',
         'telefono' => 'telefono',
         'empresa'  => ['texto', 'opcional' => true],
       ]);
   $datos tiene cada valor ya limpio; $errores, el mensaje de cada campo
   que no está bien (vacío si todo es correcto).
   ===================================================================== */

/* «2026-02-28» sí; «2026-02-31» o «2026-13-01» no */
function fecha_real(string $valor): bool
{
  return preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $valor, $p) === 1 && checkdate((int) $p[2], (int) $p[3], (int) $p[1]);
}

function limpiar_espacios(string $valor): string
{
  return trim(preg_replace('/\s+/u', ' ', $valor));
}

/* NIF y NIE: 8 cifras (o X/Y/Z y 7) y la letra de control */
function nif_correcto(string $valor): bool
{
  if (!preg_match('/^([XYZ]?)(\d{7,8})([A-Z])$/', $valor, $p)) return false;
  [, $inicial, $cifras, $letra] = $p;
  if (($inicial === '') !== (strlen($cifras) === 8)) return false;
  $numero = (int) (($inicial === '' ? '' : (string) strpos('XYZ', $inicial)) . $cifras);
  return 'TRWAGMYFPDXBNJZSQVHLCKE'[$numero % 23] === $letra;
}

/* CIF: letra de tipo de entidad, 7 cifras y un carácter de control */
function cif_correcto(string $valor): bool
{
  if (!preg_match('/^([ABCDEFGHJNPQRSUVW])(\d{7})([0-9A-J])$/', $valor, $p)) return false;
  [, $tipo, $cifras, $control] = $p;
  $suma = 0;
  foreach (str_split($cifras) as $posicion => $cifra) {
    $numero = (int) $cifra;
    if ($posicion % 2 === 0) {
      $numero *= 2;
      if ($numero > 9) $numero -= 9;
    }
    $suma += $numero;
  }
  $digito = (10 - ($suma % 10)) % 10;
  $letra = 'JABCDEFGHI'[$digito];
  if (str_contains('PQRSNW', $tipo)) return $control === $letra;
  if (str_contains('ABEH', $tipo)) return $control === (string) $digito;
  return $control === (string) $digito || $control === $letra;
}

/* Aplica un filtro. Devuelve [valor limpio, mensaje de error o ''].
   $todos: el resto de valores enviados (para «repetir la contraseña»). */
function filtrar(string $filtro, string $valor, array $regla, array $todos): array
{
  switch ($filtro) {
    case 'razon':
      $valor = limpiar_espacios($valor);
      if (mb_strlen($valor) < 2) return [$valor, 'Escriba el nombre de la empresa o el suyo.'];
      if (mb_strlen($valor) > 150) return [$valor, 'El nombre no puede tener más de 150 caracteres.'];
      if (!preg_match("/^[\p{L}\p{N} .,&'ºª()\/-]+$/u", $valor)) return [$valor, 'El nombre solo puede llevar letras, números y los signos . , & - /'];
      return [$valor, ''];

    case 'cif':
      $valor = preg_replace('/[\s.-]/', '', mb_strtoupper($valor));
      if ($valor === '') return [$valor, 'Escriba el CIF de la empresa o su NIF.'];
      if (!nif_correcto($valor) && !cif_correcto($valor)) return [$valor, 'El CIF o NIF no es correcto. Revise las cifras y la letra (ejemplo: B04123451).'];
      return [$valor, ''];

    case 'persona':
    case 'nombre':
      $valor = limpiar_espacios($valor);
      if (mb_strlen($valor) < 2) return [$valor, $filtro === 'persona' ? 'Escriba el nombre de la persona de contacto.' : 'Escriba su nombre y apellidos.'];
      if (mb_strlen($valor) > 100) return [$valor, 'El nombre no puede tener más de 100 caracteres.'];
      if (!preg_match("/^[\p{L} .'-]+$/u", $valor)) return [$valor, 'El nombre solo puede llevar letras.'];
      return [$valor, ''];

    case 'telefono':
      $cifras = preg_replace('/^(\+34|0034)/', '', preg_replace('/[\s().-]/', '', $valor));
      $valor = preg_match('/^\d{9}$/', $cifras) ? preg_replace('/(\d{3})(\d{2})(\d{2})(\d{2})/', '$1 $2 $3 $4', $cifras) : trim($valor);
      if ($valor === '') return [$valor, 'Escriba un teléfono de contacto.'];
      if (!preg_match('/^[6789]\d{2}( \d{2}){3}$/', $valor)) return [$valor, 'El teléfono debe tener 9 cifras (ejemplo: 600 12 34 56).'];
      return [$valor, ''];

    case 'correo':
      $valor = mb_strtolower(trim($valor));
      if ($valor === '') return [$valor, 'Escriba su correo electrónico.'];
      if (mb_strlen($valor) > 120) return [$valor, 'El correo no puede tener más de 120 caracteres.'];
      if (!preg_match('/^[a-z0-9._%+-]+@[a-z0-9-]+(\.[a-z0-9-]+)*\.[a-z]{2,}$/', $valor)) return [$valor, 'El correo no es correcto (ejemplo: nombre@empresa.es).'];
      return [$valor, ''];

    case 'clave':
      return [$valor, $valor === '' ? 'Escriba su contraseña.' : ''];

    case 'clave-nueva':
      if (mb_strlen($valor) < 8) return [$valor, 'La contraseña debe tener 8 caracteres como mínimo.'];
      if (strlen($valor) > 72) return [$valor, 'La contraseña no puede tener más de 72 caracteres.'];
      if (!preg_match('/\p{L}/u', $valor) || !preg_match('/\d/', $valor)) return [$valor, 'La contraseña debe llevar al menos una letra y un número.'];
      return [$valor, ''];

    case 'repetir':
      if ($valor === '') return [$valor, 'Repita la contraseña.'];
      return [$valor, $valor === ($todos[$regla['igual_a']] ?? null) ? '' : 'Las dos contraseñas no coinciden.'];

    case 'texto':
      $valor = limpiar_espacios($valor);
      if (mb_strlen($valor) < 2) return [$valor, $regla['falta'] ?? 'Rellene este campo.'];
      if (preg_match('/[<>]/', $valor)) return [$valor, 'El texto no puede llevar los signos < y >.'];
      if (isset($regla['maximo']) && mb_strlen($valor) > $regla['maximo']) return [$valor, "No puede tener más de {$regla['maximo']} caracteres."];
      return [$valor, ''];

    case 'mensaje':
      $valor = trim($valor);
      if (mb_strlen($valor) < 10) return [$valor, $regla['falta'] ?? 'Escriba al menos 10 caracteres.'];
      if (preg_match('/[<>]/', $valor)) return [$valor, 'El texto no puede llevar los signos < y >.'];
      if (isset($regla['maximo']) && mb_strlen($valor) > $regla['maximo']) return [$valor, "No puede tener más de {$regla['maximo']} caracteres."];
      return [$valor, ''];

    case 'cp':
      $valor = preg_replace('/\s/', '', $valor);
      return [$valor, preg_match('/^(0[1-9]|[1-4]\d|5[0-2])\d{3}$/', $valor) ? '' : 'El código postal debe tener 5 cifras (ejemplo: 04007).'];

    /* Fechas: que existan de verdad (checkdate: el 31 de febrero no; antes
       pasaba y hacía fallar la base de datos), y con límites para que nadie
       pida un alquiler hasta el año 9999 (revisión de seguridad del 30/11/2026) */
    case 'fecha':
      if (!fecha_real($valor)) return [$valor, 'Elija una fecha.'];
      if ($valor < date('Y-m-d')) return [$valor, 'La fecha no puede ser anterior a hoy.'];
      if ($valor > date('Y-m-d', strtotime('+2 years'))) return [$valor, 'La fecha no puede ser dentro de más de dos años.'];
      $desde = isset($regla['desde']) && is_string($todos[$regla['desde']] ?? null) ? $todos[$regla['desde']] : '';
      if ($desde !== '' && $valor < $desde) return [$valor, 'La fecha final no puede ser anterior a la inicial.'];
      if ($desde !== '' && fecha_real($desde) && strtotime($valor) - strtotime($desde) > 365 * 86400) {
        return [$valor, 'Un alquiler no puede durar más de un año. Para más tiempo, pida presupuesto.'];
      }
      return [$valor, ''];

    case 'fecha-cualquiera':
      return [$valor, fecha_real($valor) ? '' : 'Elija una fecha.'];

    case 'precio':
      $numero = preg_replace('/[\s€]/u', '', $valor);
      if (preg_match('/^\d{1,3}(\.\d{3})+(,\d+)?$/', $numero)) $numero = str_replace('.', '', $numero);
      $valor = str_replace(',', '.', $numero);
      return [$valor, preg_match('/^\d{1,8}(\.\d{1,2})?$/', $valor) ? '' : 'Escriba un importe con dos decimales como mucho (ejemplo: 114,95).'];

    case 'anio':
      $valor = trim($valor);
      $maximo = (int) date('Y') + 1;
      return [$valor, preg_match('/^\d{4}$/', $valor) && (int) $valor >= 1950 && (int) $valor <= $maximo ? '' : "Escriba un año entre 1950 y $maximo."];

    case 'usuario':
      $valor = trim($valor);
      return [$valor, preg_match('/^[\w.@-]{3,120}$/', $valor) ? '' : 'Escriba su usuario (sin espacios).'];

    /* Tarjeta de la pasarela de pago (pasarela/index.php). La última cifra
       es de control (luhn_correcto(), php/compra.php). */
    case 'tarjeta':
      $valor = preg_replace('/[\s-]/', '', $valor);
      if ($valor === '') return [$valor, 'Escriba el número de la tarjeta.'];
      if (!preg_match('/^\d{13,19}$/', $valor)) return [$valor, 'El número de la tarjeta tiene de 13 a 19 cifras.'];
      return [$valor, luhn_correcto($valor) ? '' : 'El número de la tarjeta no es correcto. Revise las cifras.'];

    case 'caducidad':
      $valor = preg_replace('/\s/', '', $valor);
      if (!preg_match('/^(0[1-9]|1[0-2])\/(\d{2})$/', $valor, $p)) return [$valor, 'Escriba la caducidad como en la tarjeta (ejemplo: 12/28).'];
      /* Vale hasta el último día de ese mes */
      return [$valor, sprintf('20%s-%s', $p[2], $p[1]) < date('Y-m') ? 'La tarjeta está caducada.' : ''];

    case 'cvv':
      $valor = trim($valor);
      return [$valor, preg_match('/^\d{3,4}$/', $valor) ? '' : 'El CVV son las 3 cifras del dorso de la tarjeta.'];

    case 'lista':
      if ($valor === '') return [$valor, 'Elija una opción.'];
      if (isset($regla['opciones']) && !in_array($valor, $regla['opciones'], true)) return [$valor, 'Elija una opción de la lista.'];
      return [$valor, ''];

    case 'casilla':
      return [$valor, $valor !== '' ? '' : ($regla['falta'] ?? 'Debe aceptar la política de privacidad para continuar.')];
  }
  throw new InvalidArgumentException("Filtro desconocido: $filtro");
}

/* Valida varios campos de $_POST de una vez (ver el ejemplo de arriba) */
function validar(array $reglas): array
{
  $datos = [];
  $errores = [];
  foreach ($reglas as $nombre => $regla) {
    $regla = is_array($regla) ? $regla : [$regla];
    /* Solo se acepta texto: si alguien manda una lista (campo[]=...) se trata como vacío */
    $valor = is_string($_POST[$nombre] ?? null) ? $_POST[$nombre] : '';
    /* Texto que no es UTF-8 válido (lo manda un programa, no nuestro formulario):
       se rechaza aquí, porque las funciones de texto de PHP lo convertirían en vacío */
    if (!mb_check_encoding($valor, 'UTF-8')) {
      $datos[$nombre] = '';
      $errores[$nombre] = 'El texto tiene caracteres no válidos. Vuelva a escribirlo.';
      continue;
    }
    $opcional = !empty($regla['opcional']);
    if ($opcional && trim($valor) === '') {
      $datos[$nombre] = '';
      continue;
    }
    [$limpio, $error] = filtrar($regla[0], $valor, $regla, $_POST);
    $datos[$nombre] = $limpio;
    if ($error !== '') $errores[$nombre] = $error;
  }
  return [$datos, $errores];
}
