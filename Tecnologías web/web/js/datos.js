/* =====================================================================
   Hermagas SL · Textos de los valores del catálogo
   Qué se enseña para cada valor de los ENUM de la base de datos
   (tipo, estado y modalidad de las máquinas).
   La lista de máquinas ya no está aquí: desde el 23/11/2026 la escribe
   js/maquinas.php a partir de la base de datos (bd/hermagas.sql), con los
   mismos campos que tenía la lista de ejemplo.
   ===================================================================== */

'use strict';

/* Textos que se enseñan para cada valor de los ENUM de la base de datos,
   traducidos con t() (js/textos.php) */
const TIPOS_MAQUINA = {
  plataforma_elevadora: { singular: t('Plataforma elevadora'), plural: t('Plataformas elevadoras') },
  manipulador_telescopico: { singular: t('Manipulador telescópico'), plural: t('Manipuladores telescópicos') },
  grua: { singular: t('Grúa'), plural: t('Grúas') },
  vehiculo_transporte: { singular: t('Vehículo de transporte'), plural: t('Vehículos de transporte') }
};

const ESTADOS_MAQUINA = {
  nueva: { corto: t('Nueva'), largo: t('Nueva') },
  segunda_mano_revisada: { corto: t('Revisada'), largo: t('Segunda mano revisada') }
};

const MODALIDADES = {
  venta: t('Venta'),
  alquiler: t('Alquiler'),
  ambas: t('Venta y alquiler')
};
