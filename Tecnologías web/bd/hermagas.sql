-- =====================================================================
-- Hermagas SL · Base de datos (versión 2, SP7)
--
-- Parte de bd/hermagas-original.sql (la del grupo) y añade:
--   1. Multiidioma: tabla «idiomas» y una tabla de textos por cada tabla
--      con textos que ve el público (máquinas, características, servicios
--      y trabajos). Lo que no depende del idioma (precios, fechas, estados)
--      se queda en la tabla principal; los textos, en «..._textos», una
--      fila por idioma. Si falta la traducción, la web usa el español.
--   2. Tarifas de los servicios (con o sin operador, por día u hora, mínimo
--      del transporte), que la web ya enseñaba y el SQL no recogía.
--   3. Mensajes de la conversación de cada presupuesto.
--   4. Intentos de pago de la pasarela (aceptados y denegados).
--   5. Mensajes del formulario de contacto.
--   6. Idioma preferido de cada usuario.
--
-- Se carga entero con:  mysql -u root < bd/hermagas.sql
-- (o desde phpMyAdmin: Importar). BORRA la base de datos si ya existía.
-- Para el hosting no se usa este fichero tal cual: se prepara una copia con
-- bd/preparar-hosting.js (ver la guía del equipo).
-- Los textos de la interfaz (menús, botones, avisos) no van aquí: están en
-- web/php/idiomas/en.php (selector ES/EN desde el 30/11/2026).
--
-- Codificación: utf8mb4 en la conexión y en cada tabla. Se dice en cada
-- CREATE TABLE y no solo en el CREATE DATABASE porque en un hosting la base
-- de datos ya existe con la codificación del proveedor (en InfinityFree,
-- latin1) y las tablas cogerían esa si no dijeran la suya.
-- =====================================================================

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS hermagas;
CREATE DATABASE hermagas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hermagas;

-- ---------------------------------------------------------------------
-- 0. IDIOMAS
-- ---------------------------------------------------------------------

CREATE TABLE idiomas (
  codigo  CHAR(2)     PRIMARY KEY,          -- ISO 639-1: es, en...
  nombre  VARCHAR(30) NOT NULL,             -- nombre en su propio idioma
  activo  BOOLEAN     NOT NULL DEFAULT TRUE,
  orden   TINYINT UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 1. USUARIOS (tabla general; clientes y administradores «heredan» de ella)
-- ---------------------------------------------------------------------

CREATE TABLE usuarios (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  login          VARCHAR(120) NOT NULL,            -- correo en clientes, nombre de usuario en administradores
  password_hash  VARCHAR(255) NOT NULL,            -- password_hash() de PHP (bcrypt), nunca en claro
  rol            ENUM('cliente','administrador') NOT NULL,
  activo         BOOLEAN      NOT NULL DEFAULT TRUE,
  idioma         CHAR(2)      NOT NULL DEFAULT 'es',
  creado_en      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_usuarios_login (login),
  FOREIGN KEY (idioma) REFERENCES idiomas(codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Intentos fallidos de entrar (contra la fuerza bruta, 30/11/2026).
-- Se cuentan por dirección IP y por usuario en los últimos 15 minutos
-- (php/usuarios.php). Antes se contaban en la sesión, y bastaba con
-- borrar la cookie para seguir probando contraseñas.
CREATE TABLE intentos_acceso (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip        VARCHAR(45)  NOT NULL,                -- IPv4 o IPv6
  login     VARCHAR(120) NOT NULL,
  momento   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX ix_intentos_ip (ip, momento),
  INDEX ix_intentos_login (login, momento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Clientes registrados
CREATE TABLE clientes (
  id                INT UNSIGNED PRIMARY KEY,      -- = usuarios.id
  razon_social      VARCHAR(150) NOT NULL,
  cif               VARCHAR(15)  NOT NULL,
  contacto          VARCHAR(100) NOT NULL,
  telefono          VARCHAR(20)  NOT NULL,
  como_nos_conocio  ENUM('google','recomendacion','otro') NULL,
  UNIQUE KEY uq_clientes_cif (cif),
  FOREIGN KEY (id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Personal de administración
CREATE TABLE administradores (
  id      INT UNSIGNED PRIMARY KEY,                -- = usuarios.id
  nombre  VARCHAR(100) NOT NULL,
  FOREIGN KEY (id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. CATÁLOGO: MÁQUINAS
-- ---------------------------------------------------------------------

CREATE TABLE maquina_modelos (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  marca      VARCHAR(60) NOT NULL,
  modelo     VARCHAR(60) NOT NULL,
  tipo       ENUM('plataforma_elevadora','manipulador_telescopico','grua','vehiculo_transporte') NOT NULL,
  modalidad  ENUM('venta','alquiler','ambas') NOT NULL,
  UNIQUE KEY uq_modelo (marca, modelo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lo que no depende del idioma. El nombre y la descripción están en maquina_textos.
CREATE TABLE maquinas (
  id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  modelo_id            INT UNSIGNED NOT NULL,
  anio                 SMALLINT UNSIGNED NOT NULL,
  estado               ENUM('nueva','segunda_mano_revisada') NOT NULL,
  precio_venta         DECIMAL(10,2) NULL,         -- IVA incluido
  precio_alquiler_dia  DECIMAL(10,2) NULL,         -- IVA incluido
  precio_consultar     BOOLEAN NOT NULL DEFAULT FALSE,
  destacada            BOOLEAN NOT NULL DEFAULT FALSE,
  estado_publicacion   ENUM('borrador','publicada','oculta','vendida_alquilada') NOT NULL DEFAULT 'borrador',
  creado_en            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (modelo_id) REFERENCES maquina_modelos(id),
  CONSTRAINT ck_maq_precio CHECK (
    precio_consultar = TRUE OR precio_venta IS NOT NULL OR precio_alquiler_dia IS NOT NULL
  ),
  CONSTRAINT ck_maq_importes CHECK (
    (precio_venta IS NULL OR precio_venta >= 0)
    AND (precio_alquiler_dia IS NULL OR precio_alquiler_dia >= 0)
  ),
  CONSTRAINT ck_maq_anio CHECK (anio BETWEEN 1950 AND 2100),
  INDEX ix_maq_publicacion (estado_publicacion, destacada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE maquina_textos (
  maquina_id   INT UNSIGNED NOT NULL,
  idioma       CHAR(2)      NOT NULL,
  nombre       VARCHAR(120) NOT NULL,
  descripcion  VARCHAR(600),
  PRIMARY KEY (maquina_id, idioma),
  FOREIGN KEY (maquina_id) REFERENCES maquinas(id) ON DELETE CASCADE,
  FOREIGN KEY (idioma)     REFERENCES idiomas(codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hasta 5 pares dato-valor por máquina (el límite se valida en la aplicación)
CREATE TABLE maquina_caracteristicas (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  maquina_id  INT UNSIGNED NOT NULL,
  orden       TINYINT UNSIGNED NOT NULL DEFAULT 1,
  UNIQUE KEY uq_carac_orden (maquina_id, orden),
  FOREIGN KEY (maquina_id) REFERENCES maquinas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE caracteristica_textos (
  caracteristica_id  INT UNSIGNED NOT NULL,
  idioma             CHAR(2)      NOT NULL,
  dato               VARCHAR(60)  NOT NULL,        -- «Altura de trabajo» / «Working height»
  valor              VARCHAR(60)  NOT NULL,        -- «12 m» / «12 m»
  PRIMARY KEY (caracteristica_id, idioma),
  FOREIGN KEY (caracteristica_id) REFERENCES maquina_caracteristicas(id) ON DELETE CASCADE,
  FOREIGN KEY (idioma)            REFERENCES idiomas(codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hasta 8 fotos por máquina; la de orden 1 es la principal. Ruta desde web/.
CREATE TABLE maquina_fotos (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  maquina_id  INT UNSIGNED NOT NULL,
  ruta        VARCHAR(255) NOT NULL,
  orden       TINYINT UNSIGNED NOT NULL DEFAULT 1,
  UNIQUE KEY uq_foto_orden (maquina_id, orden),
  FOREIGN KEY (maquina_id) REFERENCES maquinas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. CATÁLOGO: SERVICIOS
-- ---------------------------------------------------------------------

CREATE TABLE servicios (
  id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tipo                ENUM('elevacion_operador','transporte','reparacion_montaje') NOT NULL,
  precio_consultar    BOOLEAN NOT NULL DEFAULT FALSE,
  estado_publicacion  ENUM('borrador','publicada','oculta') NOT NULL DEFAULT 'borrador',
  UNIQUE KEY uq_servicio_tipo (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE servicio_textos (
  servicio_id     INT UNSIGNED NOT NULL,
  idioma          CHAR(2)      NOT NULL,
  nombre          VARCHAR(100) NOT NULL,
  titulo_seo      VARCHAR(150),                    -- título de la ficha (h1) y de la pestaña
  resumen         VARCHAR(200),                    -- una frase: subtítulo de la ficha y texto de la tarjeta
  descripcion     TEXT,                            -- máx. 120 palabras (se valida en la aplicación)
  puntos_incluye  TEXT,                            -- 3 o 4 puntos, uno por línea
  PRIMARY KEY (servicio_id, idioma),
  FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE CASCADE,
  FOREIGN KEY (idioma)      REFERENCES idiomas(codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cada servicio puede tener varias tarifas. «clave» dice cuál es; el texto
-- que se enseña («Con operador», «With operator») sale del fichero de idioma.
-- principal = TRUE: la que sale como «Desde ...» en el listado de servicios.
CREATE TABLE servicio_tarifas (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  servicio_id  INT UNSIGNED NOT NULL,
  clave        VARCHAR(30)  NOT NULL,              -- con_operador, sin_operador, km, minimo...
  tarifa       DECIMAL(10,2) NOT NULL,             -- IVA incluido
  unidad       ENUM('hora','dia','km','trayecto') NOT NULL,
  principal    BOOLEAN NOT NULL DEFAULT FALSE,
  UNIQUE KEY uq_tarifa (servicio_id, clave, unidad),
  FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE CASCADE,
  CONSTRAINT ck_tarifa CHECK (tarifa >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. TRABAJOS DESTACADOS (bloque de Inicio)
-- ---------------------------------------------------------------------

CREATE TABLE trabajos (
  id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  servicio_id        INT UNSIGNED NOT NULL,
  municipio          VARCHAR(80),
  anio               SMALLINT UNSIGNED,
  nombre_cliente     VARCHAR(120),
  autoriza_nombre    BOOLEAN NOT NULL DEFAULT FALSE,  -- sin permiso, el nombre no se publica
  visible_inicio     BOOLEAN NOT NULL DEFAULT TRUE,
  FOREIGN KEY (servicio_id) REFERENCES servicios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE trabajo_textos (
  trabajo_id   INT UNSIGNED NOT NULL,
  idioma       CHAR(2)      NOT NULL,
  titulo       VARCHAR(120) NOT NULL,
  descripcion  VARCHAR(300),
  PRIMARY KEY (trabajo_id, idioma),
  FOREIGN KEY (trabajo_id) REFERENCES trabajos(id) ON DELETE CASCADE,
  FOREIGN KEY (idioma)     REFERENCES idiomas(codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- De 1 a 4 fotos por trabajo
CREATE TABLE trabajo_fotos (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  trabajo_id  INT UNSIGNED NOT NULL,
  ruta        VARCHAR(255) NOT NULL,
  orden       TINYINT UNSIGNED NOT NULL DEFAULT 1,
  FOREIGN KEY (trabajo_id) REFERENCES trabajos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. DATOS: tabla general de PRESUPUESTOS y PEDIDOS (igual que la original)
--    presupuesto: pendiente_hermagas -> pendiente_cliente -> aceptado
--                 o cerrado_sin_acuerdo
--    pedido:      pagado -> en_preparacion -> entregado
-- ---------------------------------------------------------------------

CREATE TABLE datos (
  id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,   -- nº de presupuesto o de pedido
  tipo                ENUM('presupuesto','pedido') NOT NULL,
  cliente_id          INT UNSIGNED NULL,           -- obligatorio en presupuestos (se valida en la aplicación)
  estado              ENUM('pendiente_hermagas','pendiente_cliente','aceptado','cerrado_sin_acuerdo',
                           'pagado','en_preparacion','entregado')
                      NOT NULL DEFAULT 'pendiente_hermagas',
  nombre_contacto     VARCHAR(100) NOT NULL,
  empresa             VARCHAR(150),
  telefono            VARCHAR(20) NOT NULL,
  email               VARCHAR(120) NOT NULL,
  municipio_obra      VARCHAR(80),
  entrega             ENUM('transporte_incluido','recogida_en_taller') NOT NULL DEFAULT 'transporte_incluido',
  entrega_direccion   VARCHAR(200),
  entrega_municipio   VARCHAR(80),
  entrega_cp          VARCHAR(10),
  entrega_provincia   VARCHAR(60),
  importe             DECIMAL(10,2) NULL,          -- presupuesto: ofertado; pedido: total (IVA incluido)
  creado_en           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id),
  CONSTRAINT ck_datos_estado CHECK (
    (tipo = 'presupuesto' AND estado IN ('pendiente_hermagas','pendiente_cliente','aceptado','cerrado_sin_acuerdo'))
    OR (tipo = 'pedido'   AND estado IN ('pagado','en_preparacion','entregado'))
  ),
  CONSTRAINT ck_datos_importe CHECK (importe IS NULL OR importe >= 0),
  INDEX ix_datos_tipo_estado (tipo, estado),
  INDEX ix_datos_fecha (creado_en)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Artículos: máquina XOR servicio. Se guarda el precio de cada línea en el
-- momento de comprar (importe_linea): si luego cambia la tarifa, el pedido no cambia.
CREATE TABLE datos_items (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  dato_id        INT UNSIGNED NOT NULL,
  maquina_id     INT UNSIGNED NULL,
  servicio_id    INT UNSIGNED NULL,
  tarifa_id      INT UNSIGNED NULL,                -- tarifa elegida del servicio (con o sin operador...)
  fecha_inicio   DATE NULL,
  fecha_fin      DATE NULL,
  origen         VARCHAR(120) NULL,                -- solo transporte
  destino        VARCHAR(120) NULL,                -- solo transporte
  detalle        VARCHAR(300) NULL,                -- avería o montaje concreto
  importe_linea  DECIMAL(10,2) NULL,               -- NULL si es «Precio: consultar»
  FOREIGN KEY (dato_id)     REFERENCES datos(id) ON DELETE CASCADE,
  FOREIGN KEY (maquina_id)  REFERENCES maquinas(id),
  FOREIGN KEY (servicio_id) REFERENCES servicios(id),
  FOREIGN KEY (tarifa_id)   REFERENCES servicio_tarifas(id),
  CONSTRAINT ck_ditem_xor CHECK (
    (maquina_id IS NOT NULL AND servicio_id IS NULL)
    OR (maquina_id IS NULL AND servicio_id IS NOT NULL)
  ),
  CONSTRAINT ck_ditem_fechas CHECK (fecha_fin IS NULL OR fecha_inicio IS NULL OR fecha_fin >= fecha_inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE presupuestos (
  id             INT UNSIGNED PRIMARY KEY,         -- = datos.id
  condicion      ENUM('estandar','cliente_habitual','pack') NOT NULL DEFAULT 'estandar',
  mensaje        TEXT,                             -- solicitud inicial del cliente
  respuesta      TEXT,                             -- última oferta de Hermagas
  nota_interna   TEXT,                             -- solo la ve administración
  validez_hasta  DATE NULL,
  FOREIGN KEY (id) REFERENCES datos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Conversación del presupuesto: cada respuesta de Hermagas y cada
-- contraoferta del cliente (área del cliente, «Pedir otro»).
CREATE TABLE presupuesto_mensajes (
  id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  presupuesto_id     INT UNSIGNED NOT NULL,
  autor              ENUM('cliente','hermagas') NOT NULL,
  texto              TEXT NOT NULL,
  importe_propuesto  DECIMAL(10,2) NULL,
  creado_en          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (presupuesto_id) REFERENCES presupuestos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pedidos (
  id                     INT UNSIGNED PRIMARY KEY, -- = datos.id
  origen                 ENUM('compra','presupuesto') NOT NULL,
  presupuesto_id         INT UNSIGNED NULL,
  nif_cif                VARCHAR(15) NOT NULL,
  direccion_facturacion  VARCHAR(200) NOT NULL,
  referencia_pago        VARCHAR(40) NOT NULL,
  fecha_pago             DATETIME NOT NULL,
  UNIQUE KEY uq_pedido_presupuesto (presupuesto_id),
  FOREIGN KEY (id)             REFERENCES datos(id) ON DELETE CASCADE,
  FOREIGN KEY (presupuesto_id) REFERENCES presupuestos(id),
  CONSTRAINT ck_pedido_origen CHECK (
    (origen = 'presupuesto' AND presupuesto_id IS NOT NULL)
    OR (origen = 'compra' AND presupuesto_id IS NULL)
  )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cada intento de pago en la pasarela (simulada), aceptado o denegado.
-- De la tarjeta solo se guardan los 4 últimos dígitos: nunca el número
-- completo ni el CVV.
CREATE TABLE pagos (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  dato_id       INT UNSIGNED NULL,                 -- pedido creado (NULL si se denegó)
  cliente_id    INT UNSIGNED NULL,
  importe       DECIMAL(10,2) NOT NULL,
  resultado     ENUM('aceptado','denegado') NOT NULL,
  motivo        VARCHAR(120) NULL,                 -- por qué se denegó
  referencia    VARCHAR(40) NOT NULL,
  ultimos4      CHAR(4) NULL,
  creado_en     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (dato_id)    REFERENCES datos(id) ON DELETE SET NULL,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. ALQUILERES (los registra el administrador; los ve el cliente)
-- ---------------------------------------------------------------------

CREATE TABLE alquileres (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pedido_id  INT UNSIGNED NOT NULL,
  item_id    INT UNSIGNED NOT NULL,
  estado     ENUM('reservado','en_curso','finalizado') NOT NULL DEFAULT 'reservado',
  UNIQUE KEY uq_alquiler_item (item_id),
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
  FOREIGN KEY (item_id)   REFERENCES datos_items(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. CONTACTO
-- ---------------------------------------------------------------------

CREATE TABLE mensajes_contacto (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre     VARCHAR(100) NOT NULL,
  email      VARCHAR(120) NOT NULL,
  telefono   VARCHAR(20)  NULL,
  mensaje    TEXT         NOT NULL,
  leido      BOOLEAN      NOT NULL DEFAULT FALSE,
  creado_en  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- DATOS DE EJEMPLO (los mismos que enseñaba la web; ninguno es real)
-- Contraseñas de prueba (solo para desarrollo):
--   admin                         -> Hermagas2026
--   clientes                      -> Cliente2026
-- =====================================================================

INSERT INTO idiomas (codigo, nombre, activo, orden) VALUES
 ('es', 'Español', TRUE, 1),
 ('en', 'English', TRUE, 2);

INSERT INTO usuarios (id, login, password_hash, rol, activo, creado_en) VALUES
 (1, 'admin',                      '$2y$10$ontEbBHgDv13cMdWs8mz1uNcNXYQWiGL0jD.WcYSgZXobheE7xP2u',   'administrador', TRUE,  '2026-09-01 09:00:00'),
 (2, 'maria@almanzora.es',         '$2y$10$09E64DQGr0ChoD6ri8KHCekiW7eJ53oIG7ysXMqaK9FGxkNbzAb5W', 'cliente',       TRUE,  '2026-09-12 10:00:00'),
 (3, 'antonio@reformasindalo.es',  '$2y$10$09E64DQGr0ChoD6ri8KHCekiW7eJ53oIG7ysXMqaK9FGxkNbzAb5W', 'cliente',       TRUE,  '2026-09-20 10:00:00'),
 (4, 'carmen@obrascabodegata.es',  '$2y$10$09E64DQGr0ChoD6ri8KHCekiW7eJ53oIG7ysXMqaK9FGxkNbzAb5W', 'cliente',       TRUE,  '2026-10-01 10:00:00'),
 (5, 'jose.martin@correo.es',      '$2y$10$09E64DQGr0ChoD6ri8KHCekiW7eJ53oIG7ysXMqaK9FGxkNbzAb5W', 'cliente',       TRUE,  '2026-10-15 10:00:00'),
 (6, 'francisco@andarax.es',       '$2y$10$09E64DQGr0ChoD6ri8KHCekiW7eJ53oIG7ysXMqaK9FGxkNbzAb5W', 'cliente',       FALSE, '2026-10-22 10:00:00');

INSERT INTO administradores (id, nombre) VALUES (1, 'Administración');

INSERT INTO clientes (id, razon_social, cif, contacto, telefono, como_nos_conocio) VALUES
 (2, 'Construcciones Almanzora SL', 'B04123451', 'María López Ruiz', '600 12 34 56', 'google'),
 (3, 'Reformas Indalo SL',          'B04654323', 'Antonio Gómez',    '600 33 34 44', 'recomendacion'),
 (4, 'Obras Cabo de Gata SL',       'B04789012', 'Carmen Ruiz Sola', '600 55 56 66', 'google'),
 (5, 'José Martín',                 '12345678Z', 'José Martín',      '600 77 78 88', 'otro'),
 (6, 'Transportes del Andarax SL',  'B04112231', 'Francisco Pérez',  '600 99 90 00', NULL);

-- Modelos (marca y modelo de ejemplo salvo la tijera 12 m, que lleva los del mockup)
INSERT INTO maquina_modelos (id, marca, modelo, tipo, modalidad) VALUES
 (1,  'Genie',     'GS-4047',     'plataforma_elevadora',    'alquiler'),
 (2,  'JCB',       '535-140',     'manipulador_telescopico', 'venta'),
 (3,  'Liebherr',  'LTM 1040',    'grua',                    'ambas'),
 (4,  'Haulotte',  'HA16 RTJ',    'plataforma_elevadora',    'alquiler'),
 (5,  'Genie',     'GS-2632',     'plataforma_elevadora',    'ambas'),
 (6,  'JLG',       'E450AJ',      'plataforma_elevadora',    'venta'),
 (7,  'Haulotte',  'HA20 RTJ',    'plataforma_elevadora',    'alquiler'),
 (8,  'Genie',     'AWP-30S',     'plataforma_elevadora',    'venta'),
 (9,  'Manitou',   'MT 1740',     'manipulador_telescopico', 'ambas'),
 (10, 'Liebherr',  'LTM 1060',    'grua',                    'alquiler'),
 (11, 'Lecitrailer','Góndola 3E', 'vehiculo_transporte',     'venta'),
 (12, 'Iveco',     'Eurocargo 18','vehiculo_transporte',     'alquiler'),
 (13, 'Manitou',   'MT 932',      'manipulador_telescopico', 'venta');

INSERT INTO maquinas (id, modelo_id, anio, estado, precio_venta, precio_alquiler_dia, precio_consultar, destacada, estado_publicacion, creado_en) VALUES
 (1,  1,  2019, 'segunda_mano_revisada', NULL,     114.95, FALSE, TRUE,  'publicada', '2026-11-02'),
 (2,  2,  2018, 'segunda_mano_revisada', 58685.00, NULL,   FALSE, TRUE,  'publicada', '2026-10-28'),
 (3,  3,  2015, 'segunda_mano_revisada', NULL,     NULL,   TRUE,  TRUE,  'publicada', '2026-10-20'),
 (4,  4,  2020, 'nueva',                 NULL,     193.60, FALSE, TRUE,  'publicada', '2026-11-05'),
 (5,  5,  2021, 'nueva',                 18029.00, 84.70,  FALSE, TRUE,  'publicada', '2026-11-08'),
 (6,  6,  2018, 'segunda_mano_revisada', 38720.00, NULL,   FALSE, FALSE, 'publicada', '2026-10-15'),
 (7,  7,  2017, 'segunda_mano_revisada', NULL,     NULL,   TRUE,  FALSE, 'publicada', '2026-10-10'),
 (8,  8,  2020, 'segunda_mano_revisada', 8228.00,  NULL,   FALSE, FALSE, 'publicada', '2026-10-05'),
 (9,  9,  2019, 'segunda_mano_revisada', 71390.00, 229.90, FALSE, TRUE,  'publicada', '2026-09-30'),
 (10, 10, 2016, 'segunda_mano_revisada', NULL,     NULL,   TRUE,  FALSE, 'publicada', '2026-09-22'),
 (11, 11, 2014, 'segunda_mano_revisada', 26620.00, NULL,   FALSE, FALSE, 'publicada', '2026-09-15'),
 (12, 12, 2022, 'nueva',                 NULL,     302.50, FALSE, TRUE,  'publicada', '2026-11-10'),
 (13, 13, 2013, 'segunda_mano_revisada', NULL,     NULL,   TRUE,  FALSE, 'borrador',  '2026-11-12');

INSERT INTO maquina_textos (maquina_id, idioma, nombre, descripcion) VALUES
 (1,  'es', 'Plataforma de tijera 12 m', 'Revisada en nuestro taller antes de venderla o alquilarla. Plataforma eléctrica de tijera, silenciosa y sin emisiones, ideal para trabajos en interior y en exterior sobre suelo firme. Baterías nuevas y sistema hidráulico revisado en 2026.'),
 (1,  'en', '12 m scissor lift', 'Checked in our workshop before it is sold or rented. Electric scissor lift, quiet and emission-free, ideal for indoor and outdoor work on firm ground. New batteries and hydraulic system serviced in 2026.'),
 (2,  'es', 'Manipulador telescópico 14 m', 'Manipulador telescópico para mover cargas en obra. Se entrega revisado y listo para trabajar.'),
 (2,  'en', '14 m telehandler', 'Telehandler for moving loads on site. Delivered checked and ready to work.'),
 (3,  'es', 'Grúa autopropulsada 40 t', 'Grúa autopropulsada para elevación de cargas. El precio se prepara a medida según el trabajo.'),
 (3,  'en', '40 t mobile crane', 'Mobile crane for lifting loads. The price is tailored to each job.'),
 (4,  'es', 'Plataforma articulada 16 m', 'Plataforma elevadora para trabajos en altura. Se entrega revisada y lista para trabajar.'),
 (4,  'en', '16 m articulated boom lift', 'Aerial work platform for work at height. Delivered checked and ready to work.'),
 (5,  'es', 'Plataforma de tijera 8 m', 'Plataforma elevadora para trabajos en altura. Se entrega revisada y lista para trabajar.'),
 (5,  'en', '8 m scissor lift', 'Aerial work platform for work at height. Delivered checked and ready to work.'),
 (6,  'es', 'Plataforma articulada 16 m', 'Plataforma elevadora para trabajos en altura. Se entrega revisada y lista para trabajar.'),
 (6,  'en', '16 m articulated boom lift', 'Aerial work platform for work at height. Delivered checked and ready to work.'),
 (7,  'es', 'Plataforma articulada 20 m', 'Plataforma elevadora para trabajos en altura. Se entrega revisada y lista para trabajar.'),
 (7,  'en', '20 m articulated boom lift', 'Aerial work platform for work at height. Delivered checked and ready to work.'),
 (8,  'es', 'Plataforma de mástil 10 m', 'Plataforma elevadora para trabajos en altura. Se entrega revisada y lista para trabajar.'),
 (8,  'en', '10 m mast lift', 'Aerial work platform for work at height. Delivered checked and ready to work.'),
 (9,  'es', 'Manipulador telescópico 17 m', 'Manipulador telescópico para mover cargas en obra. Se entrega revisado y listo para trabajar.'),
 (9,  'en', '17 m telehandler', 'Telehandler for moving loads on site. Delivered checked and ready to work.'),
 (10, 'es', 'Grúa autopropulsada 60 t', 'Grúa autopropulsada para elevación de cargas. El precio se prepara a medida según el trabajo.'),
 (10, 'en', '60 t mobile crane', 'Mobile crane for lifting loads. The price is tailored to each job.'),
 (11, 'es', 'Góndola de transporte de 3 ejes', 'Vehículo para el transporte de maquinaria de obra. Se entrega revisado y con la ITV al día.'),
 (11, 'en', '3-axle low-bed trailer', 'Vehicle for transporting construction machinery. Delivered checked and with its roadworthiness test up to date.'),
 (12, 'es', 'Camión portamáquinas 18 t', 'Vehículo para el transporte de maquinaria de obra. Se entrega revisado y con la ITV al día.'),
 (12, 'en', '18 t machinery truck', 'Vehicle for transporting construction machinery. Delivered checked and with its roadworthiness test up to date.'),
 (13, 'es', 'Manipulador telescópico 9 m', 'Manipulador telescópico para mover cargas en obra.'),
 (13, 'en', '9 m telehandler', 'Telehandler for moving loads on site.');

-- Características: la máquina 1 lleva las del mockup; las demás, unas de ejemplo según su tipo
INSERT INTO maquina_caracteristicas (id, maquina_id, orden) VALUES
 (1, 1, 1), (2, 1, 2), (3, 1, 3), (4, 1, 4), (5, 1, 5),
 (6, 2, 1), (7, 2, 2), (8, 2, 3),
 (9, 3, 1), (10, 3, 2), (11, 3, 3),
 (12, 4, 1), (13, 4, 2), (14, 4, 3),
 (15, 9, 1), (16, 9, 2), (17, 9, 3),
 (18, 12, 1), (19, 12, 2), (20, 12, 3);

INSERT INTO caracteristica_textos (caracteristica_id, idioma, dato, valor) VALUES
 (1, 'es', 'Altura de trabajo', '12 m'),          (1, 'en', 'Working height', '12 m'),
 (2, 'es', 'Altura de la plataforma', '10 m'),    (2, 'en', 'Platform height', '10 m'),
 (3, 'es', 'Carga máxima', '350 kg'),             (3, 'en', 'Maximum load', '350 kg'),
 (4, 'es', 'Alimentación', 'Eléctrica'),          (4, 'en', 'Power', 'Electric'),
 (5, 'es', 'Horas de uso', '1.240 h'),            (5, 'en', 'Hours of use', '1,240 h'),
 (6, 'es', 'Altura de elevación', '14 m'),        (6, 'en', 'Lift height', '14 m'),
 (7, 'es', 'Capacidad de carga', '4.000 kg'),     (7, 'en', 'Load capacity', '4,000 kg'),
 (8, 'es', 'Alimentación', 'Diésel'),             (8, 'en', 'Power', 'Diesel'),
 (9, 'es', 'Capacidad', '40 t'),                  (9, 'en', 'Capacity', '40 t'),
 (10, 'es', 'Longitud de pluma', '35 m'),         (10, 'en', 'Boom length', '35 m'),
 (11, 'es', 'Alimentación', 'Diésel'),            (11, 'en', 'Power', 'Diesel'),
 (12, 'es', 'Altura de trabajo', '16 m'),         (12, 'en', 'Working height', '16 m'),
 (13, 'es', 'Carga máxima', '230 kg'),            (13, 'en', 'Maximum load', '230 kg'),
 (14, 'es', 'Alimentación', 'Eléctrica'),         (14, 'en', 'Power', 'Electric'),
 (15, 'es', 'Altura de elevación', '17 m'),       (15, 'en', 'Lift height', '17 m'),
 (16, 'es', 'Capacidad de carga', '4.000 kg'),    (16, 'en', 'Load capacity', '4,000 kg'),
 (17, 'es', 'Alimentación', 'Diésel'),            (17, 'en', 'Power', 'Diesel'),
 (18, 'es', 'Carga útil', '18 t'),                (18, 'en', 'Payload', '18 t'),
 (19, 'es', 'Ejes', '3'),                         (19, 'en', 'Axles', '3'),
 (20, 'es', 'Alimentación', 'Diésel'),            (20, 'en', 'Power', 'Diesel');

INSERT INTO maquina_fotos (maquina_id, ruta, orden) VALUES
 (1, 'img/tijera-12m.jpg', 1), (1, 'img/taller.jpg', 2), (1, 'img/articulada-16m.jpg', 3), (1, 'img/grua-con-operador.jpg', 4),
 (2, 'img/manipulador-14m.jpg', 1), (2, 'img/taller.jpg', 2),
 (3, 'img/grua.jpg', 1), (3, 'img/taller.jpg', 2),
 (4, 'img/articulada-16m.jpg', 1), (4, 'img/taller.jpg', 2),
 (5, 'img/tijera-12m.jpg', 1), (5, 'img/taller.jpg', 2),
 (6, 'img/articulada-16m.jpg', 1), (6, 'img/taller.jpg', 2),
 (7, 'img/articulada-16m.jpg', 1), (7, 'img/taller.jpg', 2),
 (8, 'img/tijera-12m.jpg', 1), (8, 'img/taller.jpg', 2),
 (9, 'img/manipulador-14m.jpg', 1), (9, 'img/taller.jpg', 2),
 (10, 'img/grua.jpg', 1), (10, 'img/taller.jpg', 2),
 (11, 'img/transporte.jpg', 1), (11, 'img/taller.jpg', 2),
 (12, 'img/transporte.jpg', 1), (12, 'img/taller.jpg', 2),
 (13, 'img/manipulador-14m.jpg', 1);

INSERT INTO servicios (id, tipo, precio_consultar, estado_publicacion) VALUES
 (1, 'elevacion_operador', FALSE, 'publicada'),
 (2, 'transporte',         FALSE, 'publicada'),
 (3, 'reparacion_montaje', TRUE,  'publicada');

INSERT INTO servicio_textos (servicio_id, idioma, nombre, titulo_seo, resumen, descripcion, puntos_incluye) VALUES
 (1, 'es', 'Elevación con operador', 'Elevación con operador en Almería',
  'Plataforma o grúa con operador titulado para su obra, por horas o por días.',
  'Si no tiene operador o no quiere preocuparse de la máquina, nosotros nos encargamos. Llevamos la plataforma o la grúa a su obra con un operador con experiencia, que trabaja a sus órdenes durante las horas o los días que necesite. Es la forma más cómoda de hacer trabajos en altura puntuales: montaje de fachadas, cubiertas, rótulos o estructuras.',
  'Máquina revisada y operador titulado\nTransporte a la obra incluido en Almería\nSeguro de responsabilidad civil\nPlataformas de 8 a 20 m y grúas de hasta 40 t'),
 (1, 'en', 'Lifting with operator', 'Lifting with operator in Almería',
  'Platform or crane with a qualified operator for your site, by the hour or by the day.',
  'If you have no operator or do not want to worry about the machine, we take care of it. We bring the platform or crane to your site with an experienced operator who works under your instructions for as many hours or days as you need. It is the easiest way to do occasional work at height: façades, roofs, signs or structures.',
  'Checked machine and qualified operator\nDelivery to the site included in Almería\nThird-party liability insurance\nPlatforms from 8 to 20 m and cranes up to 40 t'),
 (2, 'es', 'Transporte de maquinaria', 'Transporte de maquinaria a toda España',
  'Llevamos su máquina o la nuestra desde Almería a cualquier punto de España.',
  'Transportamos maquinaria de obra de cualquier tamaño: plataformas, manipuladores, grúas, excavadoras o vehículos. Puede contratar el transporte de su propia máquina, sin alquilarnos nada, o el de una máquina que compre en otro sitio. Si alquila o compra una máquina de Hermagas, el transporte a la obra ya va incluido en el precio.',
  'Recogida en el origen y entrega en la obra\nServicio en toda España, en camión góndola\nFecha acordada con usted\nSeguro de la carga durante el trayecto'),
 (2, 'en', 'Machinery transport', 'Machinery transport across Spain',
  'We take your machine or ours from Almería to anywhere in Spain.',
  'We transport construction machinery of any size: platforms, telehandlers, cranes, excavators or vehicles. You can book transport for your own machine, without renting anything from us, or for a machine you buy elsewhere. If you rent or buy a machine from Hermagas, delivery to the site is already included in the price.',
  'Collection at origin and delivery to the site\nService across Spain, on a low-bed truck\nDate agreed with you\nCargo insurance during the journey'),
 (3, 'es', 'Reparación y montaje', 'Reparación y montaje de maquinaria en Almería',
  'Reparamos y montamos maquinaria en nuestro taller del Pol. Ind. La Juaida.',
  'Reparamos maquinaria de obra y elevación de cualquier marca, y montamos equipos y accesorios. Como el precio depende de la avería, este servicio no se compra directamente: se añade a la cesta y le enviamos un presupuesto sin compromiso. Si prefiere traer la máquina o verla con nosotros, le atendemos en el taller.',
  'Diagnóstico de la avería en el taller\nHidráulica, motor, frenos y seguridad\nPresupuesto antes de empezar\nRecogida y entrega con nuestro camión, si lo necesita'),
 (3, 'en', 'Repair and assembly', 'Machinery repair and assembly in Almería',
  'We repair and assemble machinery in our workshop at the La Juaida industrial estate.',
  'We repair construction and lifting machinery of any brand, and we assemble equipment and attachments. As the price depends on the fault, this service cannot be bought directly: you add it to the basket and we send you a free quote. If you prefer to bring the machine or look at it with us, we will see you at the workshop.',
  'Diagnosis of the fault in the workshop\nHydraulics, engine, brakes and safety\nQuote before we start\nCollection and delivery with our truck, if you need it');

INSERT INTO servicio_tarifas (servicio_id, clave, tarifa, unidad, principal) VALUES
 (1, 'con_operador', 387.20, 'dia',      FALSE),
 (1, 'con_operador',  54.45, 'hora',     TRUE),
 (1, 'sin_operador', 254.10, 'dia',      FALSE),
 (2, 'km',             1.45, 'km',       TRUE),
 (2, 'minimo',       217.80, 'trayecto', FALSE);

INSERT INTO trabajos (id, servicio_id, municipio, anio, nombre_cliente, autoriza_nombre, visible_inicio) VALUES
 (1, 1, 'Roquetas de Mar',  2025, 'Construcciones Almanzora SL', TRUE,  TRUE),
 (2, 1, 'El Ejido',         2025, 'Cliente privado',             FALSE, TRUE),
 (3, 2, 'Almería a Murcia', 2024, 'Obras Cabo de Gata SL',       FALSE, FALSE);

INSERT INTO trabajo_textos (trabajo_id, idioma, titulo, descripcion) VALUES
 (1, 'es', 'Montaje de fachada ventilada', 'Trabajos en fachada con plataforma y operador.'),
 (1, 'en', 'Ventilated façade installation', 'Façade work with platform and operator.'),
 (2, 'es', 'Estructura de nave agrícola', 'Montaje de la estructura metálica de una nave.'),
 (2, 'en', 'Agricultural warehouse structure', 'Assembly of the steel structure of a warehouse.'),
 (3, 'es', 'Traslado de excavadora a Murcia', 'Traslado en góndola con fecha acordada.'),
 (3, 'en', 'Excavator transfer to Murcia', 'Low-bed transfer on an agreed date.');

INSERT INTO trabajo_fotos (trabajo_id, ruta, orden) VALUES
 (1, 'img/grua-con-operador.jpg', 1),
 (2, 'img/trabajo-nave.jpg', 1),
 (3, 'img/transporte.jpg', 1);

-- Pedidos (ids 6 a 8) y presupuestos (ids 11 a 15): comparten la tabla datos
INSERT INTO datos (id, tipo, cliente_id, estado, nombre_contacto, empresa, telefono, email, municipio_obra, entrega, entrega_direccion, entrega_municipio, entrega_cp, entrega_provincia, importe, creado_en) VALUES
 (6,  'pedido',      3, 'entregado',          'Antonio Gómez',    'Reformas Indalo SL',          '600 33 34 44', 'antonio@reformasindalo.es', 'Roquetas de Mar', 'recogida_en_taller',  NULL, NULL, NULL, NULL, 574.75, '2026-10-27 11:00:00'),
 (7,  'pedido',      5, 'en_preparacion',     'José Martín',      NULL,                          '600 77 78 88', 'jose.martin@correo.es',     'El Ejido',        'transporte_incluido', 'Polígono 5, nave 2', 'El Ejido', '04700', 'Almería', 4598.00, '2026-11-02 12:30:00'),
 (8,  'pedido',      2, 'pagado',             'María López Ruiz', 'Construcciones Almanzora SL', '600 12 34 56', 'maria@almanzora.es',        'Almería',         'transporte_incluido', 'Calle Rambla de Belén, 14', 'Almería', '04007', 'Almería', 1349.15, '2026-11-05 09:15:00'),
 (11, 'presupuesto', 6, 'cerrado_sin_acuerdo','Francisco Pérez',  'Transportes del Andarax SL',  '600 99 90 00', 'francisco@andarax.es',      'Gádor',           'transporte_incluido', NULL, NULL, NULL, NULL, 1890.00, '2026-10-28 10:00:00'),
 (12, 'presupuesto', 5, 'aceptado',           'José Martín',      NULL,                          '600 77 78 88', 'jose.martin@correo.es',     'El Ejido',        'transporte_incluido', NULL, NULL, NULL, NULL, 4598.00, '2026-10-30 10:00:00'),
 (13, 'presupuesto', 4, 'pendiente_cliente',  'Carmen Ruiz Sola', 'Obras Cabo de Gata SL',       '600 55 56 66', 'carmen@obrascabodegata.es', 'Níjar',           'transporte_incluido', NULL, NULL, NULL, NULL, 2310.00, '2026-11-03 10:00:00'),
 (14, 'presupuesto', 3, 'pendiente_hermagas', 'Antonio Gómez',    'Reformas Indalo SL',          '600 33 34 44', 'antonio@reformasindalo.es', 'Roquetas de Mar', 'transporte_incluido', NULL, NULL, NULL, NULL, NULL,    '2026-11-04 10:00:00'),
 (15, 'presupuesto', 2, 'pendiente_hermagas', 'María López Ruiz', 'Construcciones Almanzora SL', '600 12 34 56', 'maria@almanzora.es',        'Almería',         'transporte_incluido', NULL, NULL, NULL, NULL, NULL,    '2026-11-05 10:00:00');

INSERT INTO presupuestos (id, condicion, mensaje, respuesta, nota_interna, validez_hasta) VALUES
 (11, 'estandar',         'Busco precio para dos traslados.', 'No podemos bajar de este importe.', 'Buscaba un precio que no cubre costes.', '2026-11-10'),
 (12, 'estandar',         'Necesito el manipulador en noviembre.', 'Presupuesto con entrega en la obra.', NULL, '2026-11-20'),
 (13, 'pack',             'Pido descuento por pago inmediato.', 'Le ofrecemos el transporte de vuelta sin coste.', NULL, '2026-11-25'),
 (14, 'estandar',         'Lo necesito para una obra de dos semanas.', NULL, NULL, NULL),
 (15, 'cliente_habitual', 'Si la grúa va una semana completa, ¿podéis dejarlo en 3.993 €?', NULL, 'Cliente habitual: tiene otros dos presupuestos este año.', '2026-11-30');

INSERT INTO presupuesto_mensajes (presupuesto_id, autor, texto, importe_propuesto, creado_en) VALUES
 (13, 'hermagas', 'Le ofrecemos el transporte de vuelta sin coste.', 2310.00, '2026-11-04 09:00:00'),
 (12, 'hermagas', 'Presupuesto con entrega en la obra.', 4598.00, '2026-10-31 09:00:00'),
 (11, 'hermagas', 'No podemos bajar de este importe.', 1890.00, '2026-10-29 09:00:00');

INSERT INTO pedidos (id, origen, presupuesto_id, nif_cif, direccion_facturacion, referencia_pago, fecha_pago) VALUES
 (6, 'compra',      NULL, 'B04654323', 'Calle Mayor, 3, 04740 Roquetas de Mar', 'TPV0000000006', '2026-10-27 11:05:00'),
 (7, 'presupuesto', 12,   '12345678Z', 'Polígono 5, nave 2, 04700 El Ejido',    'TPV0000000007', '2026-11-02 12:35:00'),
 (8, 'compra',      NULL, 'B04123451', 'Calle Rambla de Belén, 14, 04007 Almería', 'TPV0000000008', '2026-11-05 09:20:00');

-- Artículos (los servicios con tarifa: 1 = con operador por día)
INSERT INTO datos_items (id, dato_id, maquina_id, servicio_id, tarifa_id, fecha_inicio, fecha_fin, origen, destino, detalle, importe_linea) VALUES
 (1, 6,  1,    NULL, NULL, '2026-10-28', '2026-11-01', NULL, NULL, NULL, 574.75),
 (2, 7,  9,    NULL, NULL, '2026-11-20', '2026-12-09', NULL, NULL, NULL, 4598.00),
 (3, 8,  1,    NULL, NULL, '2026-11-10', '2026-11-14', NULL, NULL, NULL, 574.75),
 (4, 8,  NULL, 1,    1,    '2026-11-17', '2026-11-18', NULL, NULL, NULL, 774.40),
 (5, 11, NULL, 2,    4,    NULL, NULL, 'Gádor', 'Murcia', NULL, NULL),
 (6, 11, NULL, 2,    4,    NULL, NULL, 'Murcia', 'Gádor', NULL, NULL),
 (7, 12, 9,    NULL, NULL, '2026-11-20', '2026-12-09', NULL, NULL, NULL, NULL),
 (8, 13, 4,    NULL, NULL, '2026-11-24', '2026-11-28', NULL, NULL, NULL, NULL),
 (9, 13, NULL, 2,    4,    NULL, NULL, 'Almería', 'Níjar', NULL, NULL),
 (10, 14, 4,   NULL, NULL, '2026-12-01', '2026-12-14', NULL, NULL, NULL, NULL),
 (11, 15, 1,   NULL, NULL, '2026-11-10', '2026-11-14', NULL, NULL, NULL, 574.75),
 (12, 15, NULL, 1,   1,    '2026-11-17', '2026-11-18', NULL, NULL, NULL, 774.40),
 (13, 15, 3,   NULL, NULL, '2026-11-17', '2026-11-24', NULL, NULL, NULL, NULL);

INSERT INTO alquileres (id, pedido_id, item_id, estado) VALUES
 (1, 6, 1, 'finalizado'),
 (2, 7, 2, 'reservado'),
 (3, 8, 3, 'en_curso');

INSERT INTO pagos (dato_id, cliente_id, importe, resultado, referencia, ultimos4, creado_en) VALUES
 (6, 3, 574.75,  'aceptado', 'TPV0000000006', '4242', '2026-10-27 11:05:00'),
 (7, 5, 4598.00, 'aceptado', 'TPV0000000007', '4444', '2026-11-02 12:35:00'),
 (8, 2, 1349.15, 'aceptado', 'TPV0000000008', '1881', '2026-11-05 09:20:00');
