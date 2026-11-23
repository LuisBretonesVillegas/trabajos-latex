/* =====================================================================
   Hermagas SL · Textos de los valores del catálogo
   Qué se enseña para cada valor de los ENUM de la base de datos
   (tipo, estado y modalidad de las máquinas).
   La lista de máquinas ya no está aquí: desde el 23/11/2026 la escribe
   js/maquinas.php a partir de la base de datos (bd/hermagas.sql), con los
   mismos campos que tenía la lista de ejemplo.
   ===================================================================== */

'use strict';

/* Textos que se enseñan para cada valor de los ENUM de la base de datos */
const TIPOS_MAQUINA = {
  plataforma_elevadora: { singular: 'Plataforma elevadora', plural: 'Plataformas elevadoras' },
  manipulador_telescopico: { singular: 'Manipulador telescópico', plural: 'Manipuladores telescópicos' },
  grua: { singular: 'Grúa', plural: 'Grúas' },
  vehiculo_transporte: { singular: 'Vehículo de transporte', plural: 'Vehículos de transporte' }
};

const ESTADOS_MAQUINA = {
  nueva: { corto: 'Nueva', largo: 'Nueva' },
  segunda_mano_revisada: { corto: 'Revisada', largo: 'Segunda mano revisada' }
};

const MODALIDADES = {
  venta: 'Venta',
  alquiler: 'Alquiler',
  ambas: 'Venta y alquiler'
};
