# Revisión de seguridad de la web de Hermagas

**Fecha:** 30/11/2026 · **Alcance:** todo `web/` (PHP, JavaScript, `.htaccess`) y `bd/hermagas.sql`,
en el servidor de desarrollo (XAMPP). **Método:** lectura del código y, para cada fallo, una prueba
contra `localhost` antes y después de arreglarlo. Las pruebas son automáticas (33 comprobaciones,
todas correctas tras los arreglos) y se repitió la batería del selector de idioma para comprobar que
no se había roto nada.

Categorías revisadas: inyección SQL, XSS, CSRF, autenticación y fuerza bruta, sesiones, control de
acceso por rol, redirección abierta, manipulación de parámetros y de precios, lógica de negocio
(cesta, fechas), envíos automáticos, subida de ficheros, exposición de información y configuración
del servidor.

## Resumen

| # | Fallo | Gravedad | Estado |
|--:|-------|----------|--------|
| 1 | Redirección abierta con `/\otra-web.com` | Media | Arreglado |
| 2 | Límite de intentos de acceso que se saltaba borrando la cookie | Media | Arreglado |
| 3 | Errores de PHP visibles por defecto (también en el hosting) | Media | Arreglado |
| 4 | Sin cabeceras de seguridad (CSP, marcos, tipo de fichero) | Media | Arreglado |
| 5 | Ficheros internos de `php/` accesibles por su dirección | Baja | Arreglado |
| 6 | Listado de carpetas y ficheros ocultos accesibles | Baja | Arreglado |
| 7 | Sesión sin modo estricto (fijación de sesión) | Baja | Arreglado |
| 8 | Parámetros enviados como lista provocan avisos de PHP | Baja | Arreglado |
| 9 | Sin barrera contra robots en altas y solicitudes | Baja | Arreglado |
| 10 | Fechas sin límite y fechas imposibles (error 500) | Baja | Arreglado |
| 11 | La versión de Apache sale en la cabecera `Server` | Informativa | Depende del hosting |

## Fallos encontrados

### 1. Redirección abierta (media)

**Dónde:** `direccion_vuelta()` en `php/usuarios.php`. La usan `acceso.php`, `acceso-cesta.php`,
`admin/acceso.php` e `idioma.php` para volver a la página de la que se venía (`?volver=`).

**Qué pasaba:** la comprobación aceptaba cualquier dirección que empezara por una sola `/`. Pero
`/\otra-web.com` cumple la regla, y los navegadores la leen como `//otra-web.com`, que es otra web.
Prueba: `idioma.php?idioma=es&volver=%2F%5Cotra-web.com` devolvía `Location: /\otra-web.com`.

**Riesgo:** un enlace con el dominio de Hermagas que, tras entrar o cambiar de idioma, lleva a una web
falsa (por ejemplo, una copia del acceso para robar contraseñas).

**Arreglo:** la dirección no puede llevar `\` ni espacios, la segunda letra no puede ser `/` ni `\`,
y si llega como lista (`volver[]=`) se ignora. Comprobado con `/\`, `//`, `https://` y un tabulador
escondido: todas van a Inicio; las direcciones legítimas siguen funcionando.

### 2. Fuerza bruta: el límite de intentos se saltaba (media)

**Dónde:** `comprobar_acceso()` en `php/usuarios.php`.

**Qué pasaba:** los fallos se contaban en la sesión. Un programa que borre la cookie en cada intento
(lo normal en una herramienta de ataque) nunca llegaba al límite y podía probar contraseñas sin fin,
contra clientes o contra `admin`.

**Arreglo:** nueva tabla `intentos_acceso` (en `bd/hermagas.sql`) que cuenta los fallos en la base de
datos de los últimos 15 minutos: como mucho 5 contra un mismo usuario y 20 desde una misma dirección
IP. Pasado el límite, «Demasiados intentos fallidos. Espere 15 minutos». Al acertar se borran los
fallos de ese usuario, y los intentos de más de 15 minutos se borran solos. Comprobado: el sexto fallo
contra un usuario queda bloqueado aunque cada intento use una sesión nueva, y un usuario de verdad
sigue entrando.

**Hay que reimportar la base de datos en el hosting** (o crear solo esa tabla) cuando se publique.

### 3. Errores de PHP visibles por defecto (media)

**Dónde:** `php/config.php`.

**Qué pasaba:** `'depuracion' => true` estaba puesto por defecto, y solo `config.local.php` del
hosting lo apagaba. Si al publicar faltaba ese fichero, o se subía mal, cualquier error enseñaba
rutas del servidor, nombres de ficheros y, en un error de base de datos, parte de la consulta.

**Arreglo:** la depuración solo se enciende si la web se abre desde el propio ordenador
(`127.0.0.1` o `::1`). Además, en `php/arranque.php` se aplica antes de cargar el resto del código.

### 4. Sin cabeceras de seguridad (media)

**Qué pasaba:** las páginas no mandaban ninguna cabecera de seguridad, y `X-Powered-By` anunciaba la
versión de PHP. La más importante es la que impide meter la web dentro de un marco: sin ella, otra web
podría poner el panel del Administrador en un marco invisible y engañar a quien lo usa para que pulse
donde no quiere (*clickjacking*).

**Arreglo**, en `php/arranque.php` (lo carga cada página):

- `Content-Security-Policy`: solo se ejecutan guiones de nuestra web. El único guion escrito dentro de
  la página (el de los avisos, `php/respuesta.php`) lleva un número al azar distinto en cada petición
  (*nonce*). Si alguien consiguiera colar un `<script>` en una página, el navegador no lo ejecutaría:
  es una segunda barrera contra XSS. Estilos y fuentes, solo de nuestra web y de Google Fonts.
- `X-Frame-Options: SAMEORIGIN` y `frame-ancestors 'self'`: nadie puede meter la web en un marco.
- `X-Content-Type-Options: nosniff`, `Referrer-Policy` y `Permissions-Policy` (sin cámara,
  micrófono ni ubicación).
- Se quita `X-Powered-By`.

Comprobado en el navegador: Inicio, catálogo, ficha, servicios, contacto y acceso, sin ningún aviso
de la política en la consola y con las mismas tarjetas que antes.

### 5. Ficheros internos de `php/` accesibles por su dirección (baja)

**Qué pasaba:** `/php/config.php`, `/php/usuarios.php` o `/php/marcos/sitio-arriba.php` se podían
pedir directamente. No enseñaban contraseñas, pero los marcos, abiertos sueltos, daban avisos de PHP
con rutas del disco.

**Arreglo:** `web/php/.htaccess` con `Require all denied`. PHP los sigue incluyendo con `require`;
el navegador recibe un 403.

### 6. Listado de carpetas y ficheros ocultos (baja)

**Qué pasaba:** `/img/` y `/css/` enseñaban la lista de sus ficheros, y `/.gitignore` se podía
descargar (y dice cómo se llama el fichero de contraseñas).

**Arreglo:** `web/.htaccess` con `Options -Indexes`, `ServerSignature Off` y bloqueo de los ficheros
que empiezan por punto. Comprobado: 403 en los cuatro casos; imágenes, estilos y guiones se siguen
sirviendo.

### 7. Sesión sin modo estricto (baja)

**Qué pasaba:** PHP aceptaba un identificador de sesión inventado por el visitante. Ya se cambiaba el
identificador al entrar (`session_regenerate_id`), así que el riesgo era bajo.

**Arreglo:** `session.use_strict_mode = 1` en `php/sesion.php`.

### 8. Parámetros enviados como lista (baja)

**Qué pasaba:** `clave[]=x`, `token[]=x`, `maquina[]=x` o `volver[]=x` llegaban a PHP como lista y
`(string)` daba un aviso con rutas del servidor (con la depuración encendida).

**Arreglo:** `campo()`, `token_valido()`, `direccion_vuelta()`, `salir.php`, `idioma.php` y
`maquina.php` solo aceptan texto; una lista se trata como vacía. `validar()` ya lo hacía.

### 9. Sin barrera contra robots (baja)

**Qué pasaba:** «Crear una cuenta» y «Solicitar presupuesto» no tenían nada contra los programas que
rellenan formularios solos. Se podían crear cuentas falsas o llenar el panel de solicitudes basura.

**Arreglo:** un campo trampa, `campo_trampa()` y `es_robot()` en `php/sesion.php`. Las personas no lo
ven ni llegan a él con el tabulador, y el lector de pantalla no lo lee; un robot lo rellena y su envío
se descarta. Comprobado: un alta con el campo relleno no crea la cuenta.

### 10. Fechas sin límite y fechas imposibles (baja)

**Dónde:** filtro `fecha` de `php/validacion.php` y de `js/validacion.js`.

**Qué pasaba:** se podía pedir un alquiler hasta el año 9999, con un importe absurdo en la cesta y en
la solicitud. Y una fecha como el 31 de febrero pasaba el filtro (PHP la «arreglaba» al 3 de marzo) y
después hacía fallar la base de datos (error 500).

**Arreglo:** la fecha tiene que existir (`checkdate`), no puede ser dentro de más de dos años, y un
alquiler no puede durar más de un año («Para más tiempo, pida presupuesto»). Lo mismo en el navegador
y en el servidor, con los mismos mensajes (y en inglés).

### 11. Versión de Apache en la cabecera `Server` (informativa)

`Server: Apache/2.4.58 (Win64) OpenSSL/3.1.3 PHP/8.2.12` sale en XAMPP. Se quita con
`ServerTokens Prod` en la configuración general de Apache, que no se puede poner en `.htaccess`. En el
hosting depende del proveedor. `ServerSignature Off` ya la quita de las páginas de error.

## Lo que está bien (comprobado)

- **Inyección SQL:** todas las consultas usan sentencias preparadas de PDO con la emulación apagada;
  ningún dato se pega en el texto del SQL.
- **XSS:** todo dato que se escribe en una página pasa por `e()` (`htmlspecialchars`), y el JavaScript
  usa `textContent`, nunca `innerHTML`. No hay atributos `on…` ni estilos en línea. Ahora, además, la CSP.
- **CSRF:** token en todos los formularios que cambian algo y en «Cerrar sesión», comparado con
  `hash_equals`. *Cookie* `SameSite=Lax`.
- **Contraseñas:** `password_hash` (bcrypt), con actualización automática del *hash*. Mismo mensaje
  si el usuario no existe o la contraseña está mal.
- **Sesión:** *cookie* `HttpOnly`, `Secure` con HTTPS, identificador nuevo al entrar y al salir,
  cierre tras 2 horas sin actividad.
- **Control de acceso:** cada página de `admin/` y de `cliente/` comprueba el rol antes de enseñar nada.
- **Precios:** la cesta guarda lo elegido, nunca el precio; se recalcula siempre con la base de datos.
  Tipos, opciones y servicios se comprueban contra listas cerradas.

## Pendiente (partes de la web que todavía no existen)

Estas partes llegarán con el SP7 y tienen que hacerse con las mismas reglas:

- **Subida de fotos del panel:** comprobar el tipo real del fichero (`finfo`), no fiarse de la
  extensión, cambiarle el nombre, limitar el tamaño y guardarlo donde no se pueda ejecutar PHP.
- **Área del cliente con datos reales:** cada consulta de presupuestos, pedidos y alquileres tiene que
  filtrar por el cliente que ha entrado (`WHERE cliente_id = ?`). Si no, cambiando el número de la
  dirección se verían los de otro (IDOR).
- **Formularios del panel y pago:** token, validación en el servidor y transacciones, como en la
  solicitud de presupuesto.
- **HTTPS en el hosting** (InfinityFree lo da gratis) para que la *cookie* de sesión vaya con `Secure`.
- **Riesgo aceptado:** al crear una cuenta, «Ya hay una cuenta con este correo» revela que ese correo
  está registrado. Es lo habitual (sin ese aviso el cliente no sabría qué pasa); queda limitado por el
  campo trampa.

## Segunda revisión con las skills de Claude-Red (30/11/2026)

Se instalaron en el proyecto (`.claude/skills/`) siete fichas de
[Claude-Red](https://github.com/SnailSploit/Claude-Red) que aplican a esta web: `offensive-xss`,
`offensive-idor`, `offensive-file-upload`, `offensive-open-redirect`,
`offensive-parameter-pollution`, `offensive-business-logic` y `offensive-race-condition`
(`offensive-sqli` la bloqueó el antivirus de Windows). Se leyeron antes de usarlas y sus listas de
comprobación se pasaron a 50 pruebas automáticas contra XAMPP. **Resultado: 50 de 50 correctas.**

| Ficha | Qué se probó | Resultado |
|-------|--------------|-----------|
| XSS | Carga `"><svg/onload=…>` en cada parámetro de 13 páginas; cuenta con `'`, `&` y `"` y dónde se vuelve a enseñar (barra del cliente, formulario relleno, cesta) | Siempre escapado |
| Redirección abierta | 10 variantes de la ficha: `/\\`, `///`, CRLF codificado, `@`, `javascript:`, punto ideográfico… | Ninguna sale de la web. Endurecido: `volver` solo admite caracteres ASCII visibles |
| IDOR / control de acceso | Un cliente contra 4 páginas del panel, borradores en `js/maquinas.php`, ficha y cesta de una máquina sin publicar | Todo bloqueado |
| Lógica de negocio | Precio, importe y total enviados por el cliente; `maquina_id` negativo, 0, decimal, con letras y gigante; comprar una máquina que solo se alquila; tarifa inventada; fechas al revés; solicitud sin cuenta | El precio sale siempre de la base de datos; todo lo demás, rechazado |
| Contaminación de parámetros | `opcion` y `orden` repetidos | PHP usa el último y se valida igual |
| Carreras | 25 intentos de acceso a la vez contra un usuario; 8 envíos a la vez de la misma solicitud | Solo se comprueban 5 intentos; se guarda una sola solicitud (la sesión de PHP ordena las peticiones) |
| Subida de ficheros | — | No aplica todavía: el panel no guarda fotos (ver «Pendiente») |

Observación sin riesgo: `cesta-gracias.php` («Gracias por su compra») se puede abrir directamente,
porque la compra todavía no está programada; cuando lo esté, solo debe enseñarse tras un pago real.

## Tercera revisión: prueba de intrusión con Claude-Red (30/11/2026)

Las dos rondas anteriores probaban una petición cada vez. Esta se centró en lo que no cubrían, con
las fichas `offensive-race-condition`, `offensive-business-logic` y `offensive-parameter-pollution`
y una revisión de las cabeceras: peticiones simultáneas (cada una con su sesión, para que PHP no las
ponga en fila), tiempos de respuesta, el límite de intentos usado contra el dueño de la cuenta y la
cabecera `Host`. Para simular dos atacantes se usaron `127.0.0.1` y `::1`. Cada fallo se reprodujo
antes del arreglo y la misma prueba se repitió después.

| # | Fallo | Gravedad | Antes | Después |
|--:|-------|----------|-------|---------|
| 12 | Carrera en el límite de intentos | Media | 30 contraseñas a la vez: se comprobaron 28 (límite: 5) | 5 comprobadas, 25 bloqueadas |
| 13 | Bloquear la cuenta de otro | Media | 5 fallos desde una IP dejaban fuera al dueño (también a `admin`) desde cualquier IP | El dueño entra; el atacante, bloqueado |
| 14 | Enumeración de usuarios por el tiempo | Baja | ~140 ms si el correo tiene cuenta, ~30 ms si no | 98 ms y 104 ms |
| 15 | Carrera en el alta | Baja | 10 altas iguales a la vez: 9 `PDOException` con la consulta y la ruta (en el hosting, página en blanco) | 9 avisos «Ya hay una cuenta con este correo» |
| 16 | `volver[]` en las páginas de acceso | Baja | Aviso de PHP con la ruta en `acceso.php`, `acceso-cesta.php` y `admin/acceso.php` | Sin aviso |
| 17 | Cabecera `Host` falseada | Baja | `Host: web-falsa.example` salía en los `hreflang` de cada página | Dominio propio |

**Arreglos.**

- **12:** `comprobar_acceso()` anota el intento *antes* de comprobar nada y cuenta solo los anotados
  hasta el suyo (`id <= ?`). Así el límite no depende del orden en que lleguen las peticiones.
- **13:** tres límites en 15 minutos: 5 fallos contra un usuario desde una misma IP, 20 desde una IP
  y 50 contra un usuario sumando todas las IP (este último no se ha podido probar: hacen falta más de
  dos direcciones). Al acertar se borran solo los fallos de esa IP.
- **14:** si el usuario no existe se hace igualmente `password_verify` contra `HASH_FALSO`.
- **15:** `procesar_registro()` captura el error 1062 (clave única repetida) y responde con el aviso
  del campo, correo o CIF.
- **16:** función `parametro()` (como `campo()`, para `$_GET`): solo acepta texto.
- **17:** función `origen()`: solo acepta los nombres de `$CONFIG['dominios']`. **Si se publica con
  otro dominio, hay que añadirlo a esa lista.**

Después de los arreglos se repitió la batería (todo correcto) y se abrieron todas las páginas, en
español y en inglés, sin errores de PHP. La base de datos no cambia.

## Ficheros cambiados

`web/.htaccess` (nuevo), `web/php/.htaccess` (nuevo), `php/arranque.php`, `php/config.php`,
`php/sesion.php`, `php/usuarios.php`, `php/funciones.php`, `php/validacion.php`, `php/respuesta.php`,
`php/idiomas/en.php`, `php/idiomas/en-js.php`, `salir.php`, `idioma.php`, `maquina.php`,
`acceso.php`, `acceso-cesta.php`, `cesta-presupuesto.php`, `css/base.css`, `js/validacion.js`,
`bd/hermagas.sql` (tabla `intentos_acceso`). Explicado también en la guía del equipo.

Tercera revisión: `php/usuarios.php`, `php/funciones.php`, `php/config.php`,
`php/marcos/sitio-arriba.php`, `acceso.php`, `acceso-cesta.php`, `admin/acceso.php`. Explicado en la
guía del equipo y en el SP5 (apartado «Prueba de intrusión con las fichas de Claude-Red»).
