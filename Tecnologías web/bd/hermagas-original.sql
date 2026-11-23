
DROP DATABASE IF EXISTS hermagas;
CREATE DATABASE hermagas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hermagas;

-- ---------------------------------------------------------------------
-- 1. USUARIOS (tabla general; clientes y administradores "heredan" de ella)
--    Las 3 tablas importantes: usuarios, clientes y administradores.
-- ---------------------------------------------------------------------

CREATE TABLE usuarios (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  login          VARCHAR(120) NOT NULL,            -- email en clientes, nombre de usuario en administradores
  password_hash  VARCHAR(255) NOT NULL,            -- bcrypt, nunca en claro
  rol            ENUM('cliente','administrador') NOT NULL,
  activo         BOOLEAN      NOT NULL DEFAULT TRUE,
  creado_en      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_usuarios_login (login)
) ENGINE=InnoDB;

-- Clientes registrados (4.1 del Visitante, 5.1 del Administrador)
CREATE TABLE clientes (
  id                INT UNSIGNED PRIMARY KEY,      -- = usuarios.id
  razon_social      VARCHAR(150) NOT NULL,
  cif               VARCHAR(15)  NOT NULL,
  contacto          VARCHAR(100) NOT NULL,
  telefono          VARCHAR(20)  NOT NULL,
  como_nos_conocio  ENUM('google','recomendacion','otro') NULL,
  UNIQUE KEY uq_clientes_cif (cif),
  FOREIGN KEY (id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Personal de administración (acceso al panel)
CREATE TABLE administradores (
  id      INT UNSIGNED PRIMARY KEY,                -- = usuarios.id
  nombre  VARCHAR(100) NOT NULL,
  FOREIGN KEY (id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. CATÁLOGO: MÁQUINAS Y SERVICIOS
--    (sin "slug": el filtro/URL se genera en el código con una función
--     que aplica toLowerCase, trim, quitar acentos y espacios, etc.)
-- ---------------------------------------------------------------------

-- Tabla general: de aquí heredan las máquinas concretas
CREATE TABLE maquina_modelos (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  marca      VARCHAR(60) NOT NULL,
  modelo     VARCHAR(60) NOT NULL,
  tipo       ENUM('plataforma_elevadora','manipulador_telescopico','grua','vehiculo_transporte') NOT NULL,
  modalidad  ENUM('venta','alquiler','ambas') NOT NULL,
  UNIQUE KEY uq_modelo (marca, modelo)
) ENGINE=InnoDB;

CREATE TABLE maquinas (
  id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  modelo_id            INT UNSIGNED NOT NULL,      -- hereda marca, modelo, tipo y modalidad
  nombre               VARCHAR(120) NOT NULL,
  anio                 SMALLINT UNSIGNED NOT NULL,
  estado               ENUM('nueva','segunda_mano_revisada') NOT NULL,
  precio_venta         DECIMAL(10,2) NULL,         -- IVA incluido, 2 decimales (ej. 27.67)
  precio_alquiler_dia  DECIMAL(10,2) NULL,         -- IVA incluido, 2 decimales
  precio_consultar     BOOLEAN NOT NULL DEFAULT FALSE,
  descripcion          VARCHAR(600),
  destacada            BOOLEAN NOT NULL DEFAULT FALSE,
  estado_publicacion   ENUM('borrador','publicada','oculta','vendida_alquilada') NOT NULL DEFAULT 'borrador',
  creado_en            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (modelo_id) REFERENCES maquina_modelos(id),
  -- MySQL no permite comprobar otra tabla en un CHECK: que el precio case con la
  -- modalidad del modelo (venta/alquiler/ambas) se valida en la aplicación.
  CONSTRAINT ck_maq_precio CHECK (
    precio_consultar = TRUE OR precio_venta IS NOT NULL OR precio_alquiler_dia IS NOT NULL
  ),
  CONSTRAINT ck_maq_importes CHECK (
    (precio_venta IS NULL OR precio_venta >= 0)
    AND (precio_alquiler_dia IS NULL OR precio_alquiler_dia >= 0)
  ),
  CONSTRAINT ck_maq_anio CHECK (anio BETWEEN 1950 AND 2100)
) ENGINE=InnoDB;

-- Hasta 5 pares dato-valor por máquina (la limitación se valida en la aplicación)
CREATE TABLE maquina_caracteristicas (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  maquina_id  INT UNSIGNED NOT NULL,
  dato        VARCHAR(60) NOT NULL,                -- p. ej. "Altura de trabajo"
  valor       VARCHAR(60) NOT NULL,                -- p. ej. "12 m"
  orden       TINYINT UNSIGNED NOT NULL DEFAULT 1,
  FOREIGN KEY (maquina_id) REFERENCES maquinas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Hasta 8 fotos por máquina; la de orden 1 es la principal
CREATE TABLE maquina_fotos (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  maquina_id  INT UNSIGNED NOT NULL,
  ruta        VARCHAR(255) NOT NULL,
  orden       TINYINT UNSIGNED NOT NULL DEFAULT 1,
  UNIQUE KEY uq_foto_orden (maquina_id, orden),
  FOREIGN KEY (maquina_id) REFERENCES maquinas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE servicios (
  id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tipo                ENUM('elevacion_operador','transporte','reparacion_montaje') NOT NULL,
  nombre              VARCHAR(100) NOT NULL,
  titulo_seo          VARCHAR(150),                -- p. ej. "Elevación con operador en Almería"
  descripcion         TEXT,                        -- máx. 120 palabras (validar en la app)
  puntos_incluye      TEXT,                        -- 3-4 puntos, uno por línea
  tarifa              DECIMAL(10,2) NULL,          -- 2 decimales
  unidad_tarifa       ENUM('hora','dia','km','trayecto') NULL,
  precio_consultar    BOOLEAN NOT NULL DEFAULT FALSE,
  estado_publicacion  ENUM('borrador','publicada','oculta') NOT NULL DEFAULT 'borrador',
  CONSTRAINT ck_serv_precio CHECK (
    precio_consultar = TRUE OR (tarifa IS NOT NULL AND unidad_tarifa IS NOT NULL)
  ),
  CONSTRAINT ck_serv_tarifa CHECK (tarifa IS NULL OR tarifa >= 0)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. TRABAJOS DESTACADOS (bloque de Inicio)
-- ---------------------------------------------------------------------

CREATE TABLE trabajos (
  id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titulo             VARCHAR(120) NOT NULL,
  servicio_id        INT UNSIGNED NOT NULL,
  municipio          VARCHAR(80),
  anio               SMALLINT UNSIGNED,
  descripcion        VARCHAR(300),
  nombre_cliente     VARCHAR(120),
  autoriza_nombre    BOOLEAN NOT NULL DEFAULT FALSE,  -- sin permiso, el nombre no se publica
  visible_inicio     BOOLEAN NOT NULL DEFAULT TRUE,
  FOREIGN KEY (servicio_id) REFERENCES servicios(id)
) ENGINE=InnoDB;

-- De 1 a 4 fotos por trabajo
CREATE TABLE trabajo_fotos (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  trabajo_id  INT UNSIGNED NOT NULL,
  ruta        VARCHAR(255) NOT NULL,
  orden       TINYINT UNSIGNED NOT NULL DEFAULT 1,
  FOREIGN KEY (trabajo_id) REFERENCES trabajos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. DATOS (clase general de la que heredan PRESUPUESTOS y PEDIDOS)
--    Contiene todo lo que comparten: contacto, entrega, importe y estado.
--    "tipo" indica si la fila es un presupuesto o un pedido.
--
--    Estados:
--      presupuesto: pendiente_hermagas -> pendiente_cliente -> aceptado
--                   o cerrado_sin_acuerdo.
--      pedido:      pagado -> en_preparacion -> entregado.
--    ("Aceptado, pendiente de pago" = presupuesto aceptado sin pedido asociado.)
--    La antigua tabla de estados del pedido desaparece: el estado va aquí.
-- ---------------------------------------------------------------------

CREATE TABLE datos (
  id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,   -- nº de ticket / nº de pedido
  tipo                ENUM('presupuesto','pedido') NOT NULL,
  cliente_id          INT UNSIGNED NULL,           -- obligatorio en presupuestos (se valida en la app); NULL si compra sin cuenta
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
  importe             DECIMAL(10,2) NULL,          -- presupuesto: importe ofertado; pedido: total (IVA incluido)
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
) ENGINE=InnoDB;

-- Artículos de la cesta (presupuesto o pedido): máquina XOR servicio.
-- Ya no llevan importe (vive solo en datos), ni modalidad ni con_operador:
--   * servicio_id informado           -> es un servicio
--   * máquina con fechas              -> es un alquiler
--   * máquina sin fechas              -> es una compra
--   * operador: lo implica el servicio de tipo 'elevacion_operador'
CREATE TABLE datos_items (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  dato_id       INT UNSIGNED NOT NULL,
  maquina_id    INT UNSIGNED NULL,
  servicio_id   INT UNSIGNED NULL,
  fecha_inicio  DATE NULL,                         -- solo en alquileres y servicios por días
  fecha_fin     DATE NULL,
  origen        VARCHAR(120) NULL,                 -- solo servicio de transporte
  destino       VARCHAR(120) NULL,                 -- solo servicio de transporte
  detalle       VARCHAR(300) NULL,                 -- avería o montaje concreto
  FOREIGN KEY (dato_id)     REFERENCES datos(id) ON DELETE CASCADE,
  FOREIGN KEY (maquina_id)  REFERENCES maquinas(id),
  FOREIGN KEY (servicio_id) REFERENCES servicios(id),
  CONSTRAINT ck_ditem_xor CHECK (
    (maquina_id IS NOT NULL AND servicio_id IS NULL)
    OR (maquina_id IS NULL AND servicio_id IS NOT NULL)
  ),
  CONSTRAINT ck_ditem_fechas CHECK (fecha_fin IS NULL OR fecha_inicio IS NULL OR fecha_fin >= fecha_inicio)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 5. PRESUPUESTOS (hereda de datos; solo lo propio del presupuesto)
--    Los mensajes y los importes por artículo se han integrado aquí.
-- ---------------------------------------------------------------------

CREATE TABLE presupuestos (
  id             INT UNSIGNED PRIMARY KEY,         -- = datos.id
  condicion      ENUM('estandar','cliente_habitual','pack') NOT NULL DEFAULT 'estandar',
                                                   -- el importe cambia según cliente habitual, pack, etc.
  mensaje        TEXT,                             -- solicitud del cliente
  respuesta      TEXT,                             -- respuesta / oferta de Hermagas
  nota_interna   TEXT,                             -- solo visible para administración
  validez_hasta  DATE NULL,
  FOREIGN KEY (id) REFERENCES datos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 6. PEDIDOS (hereda de datos; compras online y presupuestos aceptados y pagados)
-- ---------------------------------------------------------------------

CREATE TABLE pedidos (
  id                     INT UNSIGNED PRIMARY KEY, -- = datos.id
  origen                 ENUM('compra','presupuesto') NOT NULL,
  presupuesto_id         INT UNSIGNED NULL,        -- solo si origen = 'presupuesto'
  nif_cif                VARCHAR(15) NOT NULL,
  direccion_facturacion  VARCHAR(200) NOT NULL,
  referencia_pago        VARCHAR(40) NOT NULL,     -- referencia de la pasarela
  fecha_pago             DATETIME NOT NULL,
  UNIQUE KEY uq_pedido_presupuesto (presupuesto_id),   -- un presupuesto -> un pedido
  FOREIGN KEY (id)             REFERENCES datos(id) ON DELETE CASCADE,
  FOREIGN KEY (presupuesto_id) REFERENCES presupuestos(id),
  CONSTRAINT ck_pedido_origen CHECK (
    (origen = 'presupuesto' AND presupuesto_id IS NOT NULL)
    OR (origen = 'compra' AND presupuesto_id IS NULL)
  )
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 7. ALQUILERES (los registra el administrador; los ve el cliente)
--    Cada alquiler está unido a su pedido y a la línea del pedido que se
--    alquila: la máquina y las fechas salen de datos_items, y el cliente y
--    el municipio de la obra salen de datos.
--    (Que el item pertenezca a ese pedido y sea un alquiler de máquina
--     se valida en la aplicación.)
-- ---------------------------------------------------------------------

CREATE TABLE alquileres (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pedido_id  INT UNSIGNED NOT NULL,
  item_id    INT UNSIGNED NOT NULL,
  estado     ENUM('reservado','en_curso','finalizado') NOT NULL DEFAULT 'reservado',
  UNIQUE KEY uq_alquiler_item (item_id),
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
  FOREIGN KEY (item_id)   REFERENCES datos_items(id)
) ENGINE=InnoDB;

-- =====================================================================
-- DATOS DE EJEMPLO
-- (los hashes son de relleno: en la web real se generan con bcrypt)
-- =====================================================================

INSERT INTO usuarios (login, password_hash, rol, activo) VALUES
 ('admin',                '$2y$10$hashDeEjemploAdminNoValido.................................', 'administrador', TRUE),  -- id 1
 ('ana@levante.example',  '$2y$10$hashEjemplo1', 'cliente', TRUE),                                                    -- id 2
 ('juan@poniente.example','$2y$10$hashEjemplo2', 'cliente', TRUE),                                                    -- id 3
 ('pedro@ruiz.example',   '$2y$10$hashEjemplo3', 'cliente', FALSE);                                                   -- id 4

INSERT INTO administradores (id, nombre) VALUES
 (1, 'Administrador');

INSERT INTO clientes (id, razon_social, cif, contacto, telefono, como_nos_conocio) VALUES
 (2, 'Construcciones Levante, S.L.', 'B04123456', 'Ana López',   '600111222', 'google'),
 (3, 'Reformas Poniente, S.A.',      'A04654321', 'Juan Martín', '600333444', 'recomendacion'),
 (4, 'Pedro Ruiz Gómez',             '27123456A', 'Pedro Ruiz',  '600555666', NULL);

INSERT INTO maquina_modelos (marca, modelo, tipo, modalidad) VALUES
 ('Marca', 'Modelo tijera 12',      'plataforma_elevadora',    'ambas'),     -- id 1
 ('Marca', 'Modelo telescópico 14', 'manipulador_telescopico', 'venta'),     -- id 2
 ('Marca', 'Modelo grúa',           'grua',                    'ambas'),     -- id 3
 ('Marca', 'Modelo articulada 16',  'plataforma_elevadora',    'alquiler'),  -- id 4
 ('Marca', 'Modelo articulada 20',  'plataforma_elevadora',    'alquiler');  -- id 5

INSERT INTO maquinas (modelo_id, nombre, anio, estado, precio_venta, precio_alquiler_dia, precio_consultar, descripcion, destacada, estado_publicacion) VALUES
 (1, 'Plataforma de tijera 12 m',    2019, 'segunda_mano_revisada', 18500.00, 120.00, FALSE, 'Revisada en nuestro taller antes de venderla o alquilarla.', TRUE,  'publicada'),
 (2, 'Manipulador telescópico 14 m', 2018, 'segunda_mano_revisada', 32000.00, NULL,   FALSE, 'Revisado en nuestro taller.', TRUE,  'publicada'),
 (3, 'Grúa autopropulsada',          2015, 'segunda_mano_revisada', NULL,     NULL,   TRUE,  'Precio a medida según el caso.', FALSE, 'publicada'),
 (4, 'Plataforma articulada 16 m',   2020, 'nueva',                 NULL,     150.00, FALSE, 'Nueva por encargo.', TRUE,  'publicada'),
 (5, 'Plataforma articulada 20 m',   2017, 'segunda_mano_revisada', NULL,     NULL,   TRUE,  NULL, FALSE, 'borrador');

INSERT INTO maquina_caracteristicas (maquina_id, dato, valor, orden) VALUES
 (1, 'Altura de trabajo', '12 m', 1),
 (1, 'Carga máxima', '450 kg', 2),
 (1, 'Alimentación', 'Eléctrica', 3),
 (2, 'Altura de elevación', '14 m', 1),
 (2, 'Capacidad de carga', '4000 kg', 2);

INSERT INTO maquina_fotos (maquina_id, ruta, orden) VALUES
 (1, '/img/maquinas/tijera12-1.jpg', 1),
 (1, '/img/maquinas/tijera12-2.jpg', 2),
 (2, '/img/maquinas/telescopico14-1.jpg', 1),
 (3, '/img/maquinas/grua-1.jpg', 1);

INSERT INTO servicios (tipo, nombre, titulo_seo, descripcion, puntos_incluye, tarifa, unidad_tarifa, precio_consultar, estado_publicacion) VALUES
 ('elevacion_operador', 'Elevación con operador',   'Elevación con operador en Almería',   'Plataforma o grúa con operador para su obra.', 'Operador cualificado\nMáquina incluida\nPor horas o por días', 55.00, 'hora', FALSE, 'publicada'),
 ('transporte',         'Transporte de maquinaria', 'Transporte de maquinaria a toda España','Su máquina o la nuestra, a cualquier punto de España.', 'Recogida en origen\nEntrega en la obra\nFecha acordada', 1.80, 'km', FALSE, 'publicada'),
 ('reparacion_montaje', 'Reparación y montaje',     'Reparación y montaje de maquinaria en Almería','Reparamos y montamos maquinaria en nuestro taller.', NULL, NULL, NULL, TRUE, 'publicada');

INSERT INTO trabajos (titulo, servicio_id, municipio, anio, descripcion, nombre_cliente, autoriza_nombre, visible_inicio) VALUES
 ('Elevación en obra de reforma', 1, 'Roquetas de Mar', 2025, 'Trabajos en fachada con plataforma y operador.', 'Construcciones Levante', TRUE,  TRUE),
 ('Traslado de grúa a Valencia',  2, 'Almería',          2025, NULL, 'Cliente privado', FALSE, TRUE);

INSERT INTO trabajo_fotos (trabajo_id, ruta, orden) VALUES
 (1, '/img/trabajos/t1-1.jpg', 1),
 (2, '/img/trabajos/t2-1.jpg', 1);

-- ---------------------------------------------------------------------
-- Filas generales (datos): primero se insertan todas para fijar los ids
--   1 presupuesto de Ana (pendiente de Hermagas)
--   2 presupuesto de Juan (aceptado)
--   3 pedido de Juan (nace del presupuesto 2)
--   4 compra directa de un visitante sin cuenta
--   5 pedido de alquiler de Ana (máquina 1)
--   6 pedido de alquiler de Juan (máquina 4)
-- ---------------------------------------------------------------------
INSERT INTO datos (tipo, cliente_id, estado, nombre_contacto, empresa, telefono, email, municipio_obra, entrega, entrega_direccion, entrega_municipio, entrega_cp, entrega_provincia, importe) VALUES
 ('presupuesto', 2,    'pendiente_hermagas', 'Ana López',   'Construcciones Levante, S.L.', '600111222', 'ana@levante.example',   'Almería',  'transporte_incluido', NULL, NULL, NULL, NULL, NULL),
 ('presupuesto', 3,    'aceptado',           'Juan Martín', 'Reformas Poniente, S.A.',      '600333444', 'juan@poniente.example', 'El Ejido', 'transporte_incluido', NULL, NULL, NULL, NULL, 30500.00),
 ('pedido',      3,    'en_preparacion',     'Juan Martín', 'Reformas Poniente, S.A.',      '600333444', 'juan@poniente.example', 'El Ejido', 'transporte_incluido', 'Polígono 5, nave 2', 'El Ejido', '04700', 'Almería', 30500.00),
 ('pedido',      NULL, 'pagado',             'Luis Gómez',  NULL,                           '600777888', 'luis@gomez.example',    NULL,       'recogida_en_taller',  NULL, NULL, NULL, NULL, 18500.00),
 ('pedido',      2,    'entregado',          'Ana López',   'Construcciones Levante, S.L.', '600111222', 'ana@levante.example',   'Almería',  'transporte_incluido', 'Obra Av. Mediterráneo 10', 'Almería', '04003', 'Almería', 2280.00),
 ('pedido',      3,    'pagado',             'Juan Martín', 'Reformas Poniente, S.A.',      '600333444', 'juan@poniente.example', 'El Ejido', 'transporte_incluido', 'Polígono 5, nave 2', 'El Ejido', '04700', 'Almería', 2250.00);

INSERT INTO presupuestos (id, condicion, mensaje, respuesta, validez_hasta) VALUES
 (1, 'estandar',         'Lo necesito para una obra de dos semanas.', NULL, NULL),
 (2, 'cliente_habitual', 'Pido descuento por pago inmediato.', 'Le ofrecemos un descuento.', '2026-11-30');

INSERT INTO pedidos (id, origen, presupuesto_id, nif_cif, direccion_facturacion, referencia_pago, fecha_pago) VALUES
 (3, 'presupuesto', 2,    'A04654321', 'Calle Mayor 1, El Ejido',  'TPV0000000001', '2026-11-10 12:30:00'),
 (4, 'compra',      NULL, '12345678Z', 'Calle Sol 3, Almería',     'TPV0000000002', '2026-11-12 10:00:00'),
 (5, 'compra',      NULL, 'B04123456', 'Calle Levante 5, Almería', 'TPV0000000003', '2026-10-30 09:00:00'),
 (6, 'compra',      NULL, 'A04654321', 'Calle Mayor 1, El Ejido',  'TPV0000000004', '2026-11-14 11:00:00');

INSERT INTO datos_items (dato_id, maquina_id, servicio_id, fecha_inicio, fecha_fin) VALUES
 (1, 1,    NULL, '2026-12-01', '2026-12-14'),   -- item 1: alquiler
 (1, NULL, 1,    '2026-12-01', '2026-12-14'),   -- item 2: elevación con operador
 (1, 3,    NULL, NULL, NULL),                   -- item 3: compra
 (2, 2,    NULL, NULL, NULL),                   -- item 4: compra
 (3, 2,    NULL, NULL, NULL),                   -- item 5: compra
 (4, 1,    NULL, NULL, NULL),                   -- item 6: compra
 (5, 1,    NULL, '2026-11-02', '2026-11-20'),   -- item 7: alquiler
 (6, 4,    NULL, '2026-12-01', '2026-12-15');   -- item 8: alquiler

INSERT INTO alquileres (pedido_id, item_id, estado) VALUES
 (5, 7, 'en_curso'),
 (6, 8, 'reservado');
