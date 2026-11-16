/* =====================================================================
   Hermagas SL · Datos de ejemplo del catálogo
   Mientras no exista el servidor, el catálogo sale de este fichero.
   Los campos se llaman igual que las columnas de la base de datos
   (tablas maquina_modelos y maquinas de HermagasSLTW.sql), para que en
   la fase de backend baste con cambiar este fichero por una consulta.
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

/* Precios con IVA incluido. precio_consultar = true: «Precio: consultar». */
const MAQUINAS = [
  { id: 1, tipo: 'plataforma_elevadora', modalidad: 'alquiler', nombre: 'Plataforma de tijera 12 m', anio: 2019,
    estado: 'segunda_mano_revisada', precio_venta: null, precio_alquiler_dia: 114.95, precio_consultar: false,
    destacada: true, estado_publicacion: 'publicada', creado_en: '2026-11-02', foto: 'tijera-12m.jpg' },
  { id: 2, tipo: 'manipulador_telescopico', modalidad: 'venta', nombre: 'Manipulador telescópico 14 m', anio: 2018,
    estado: 'segunda_mano_revisada', precio_venta: 58685, precio_alquiler_dia: null, precio_consultar: false,
    destacada: true, estado_publicacion: 'publicada', creado_en: '2026-10-28', foto: 'manipulador-14m.jpg' },
  { id: 3, tipo: 'grua', modalidad: 'ambas', nombre: 'Grúa autopropulsada 40 t', anio: 2015,
    estado: 'segunda_mano_revisada', precio_venta: null, precio_alquiler_dia: null, precio_consultar: true,
    destacada: true, estado_publicacion: 'publicada', creado_en: '2026-10-20', foto: 'grua.jpg' },
  { id: 4, tipo: 'plataforma_elevadora', modalidad: 'alquiler', nombre: 'Plataforma articulada 16 m', anio: 2020,
    estado: 'nueva', precio_venta: null, precio_alquiler_dia: 193.6, precio_consultar: false,
    destacada: true, estado_publicacion: 'publicada', creado_en: '2026-11-05', foto: 'articulada-16m.jpg' },
  { id: 5, tipo: 'plataforma_elevadora', modalidad: 'ambas', nombre: 'Plataforma de tijera 8 m', anio: 2021,
    estado: 'nueva', precio_venta: 18029, precio_alquiler_dia: 84.7, precio_consultar: false,
    destacada: true, estado_publicacion: 'publicada', creado_en: '2026-11-08', foto: 'tijera-12m.jpg' },
  { id: 6, tipo: 'plataforma_elevadora', modalidad: 'venta', nombre: 'Plataforma articulada 16 m', anio: 2018,
    estado: 'segunda_mano_revisada', precio_venta: 38720, precio_alquiler_dia: null, precio_consultar: false,
    destacada: false, estado_publicacion: 'publicada', creado_en: '2026-10-15', foto: 'articulada-16m.jpg' },
  { id: 7, tipo: 'plataforma_elevadora', modalidad: 'alquiler', nombre: 'Plataforma articulada 20 m', anio: 2017,
    estado: 'segunda_mano_revisada', precio_venta: null, precio_alquiler_dia: null, precio_consultar: true,
    destacada: false, estado_publicacion: 'publicada', creado_en: '2026-10-10', foto: 'articulada-16m.jpg' },
  { id: 8, tipo: 'plataforma_elevadora', modalidad: 'venta', nombre: 'Plataforma de mástil 10 m', anio: 2020,
    estado: 'segunda_mano_revisada', precio_venta: 8228, precio_alquiler_dia: null, precio_consultar: false,
    destacada: false, estado_publicacion: 'publicada', creado_en: '2026-10-05', foto: 'tijera-12m.jpg' },
  { id: 9, tipo: 'manipulador_telescopico', modalidad: 'ambas', nombre: 'Manipulador telescópico 17 m', anio: 2019,
    estado: 'segunda_mano_revisada', precio_venta: 71390, precio_alquiler_dia: 229.9, precio_consultar: false,
    destacada: true, estado_publicacion: 'publicada', creado_en: '2026-09-30', foto: 'manipulador-14m.jpg' },
  { id: 10, tipo: 'grua', modalidad: 'alquiler', nombre: 'Grúa autopropulsada 60 t', anio: 2016,
    estado: 'segunda_mano_revisada', precio_venta: null, precio_alquiler_dia: null, precio_consultar: true,
    destacada: false, estado_publicacion: 'publicada', creado_en: '2026-09-22', foto: 'grua.jpg' },
  { id: 11, tipo: 'vehiculo_transporte', modalidad: 'venta', nombre: 'Góndola de transporte de 3 ejes', anio: 2014,
    estado: 'segunda_mano_revisada', precio_venta: 26620, precio_alquiler_dia: null, precio_consultar: false,
    destacada: false, estado_publicacion: 'publicada', creado_en: '2026-09-15', foto: 'transporte.jpg' },
  { id: 12, tipo: 'vehiculo_transporte', modalidad: 'alquiler', nombre: 'Camión portamáquinas 18 t', anio: 2022,
    estado: 'nueva', precio_venta: null, precio_alquiler_dia: 302.5, precio_consultar: false,
    destacada: true, estado_publicacion: 'publicada', creado_en: '2026-11-10', foto: 'transporte.jpg' },
  /* Un borrador: no debe aparecer nunca en la web pública */
  { id: 13, tipo: 'manipulador_telescopico', modalidad: 'venta', nombre: 'Manipulador telescópico 9 m', anio: 2013,
    estado: 'segunda_mano_revisada', precio_venta: null, precio_alquiler_dia: null, precio_consultar: true,
    destacada: false, estado_publicacion: 'borrador', creado_en: '2026-11-12', foto: 'manipulador-14m.jpg' }
];

/* ---------------------------------------------------------------------
   Datos de la ficha (1.1): marca, modelo, descripción, características
   (tabla maquina_caracteristicas: hasta 5 pares dato-valor) y fotos
   (tabla maquina_fotos: hasta 8; la primera es la principal).
   La máquina 1 lleva los datos del mockup. Las demás, mientras no haya
   datos reales, toman unos de ejemplo según su tipo.
   --------------------------------------------------------------------- */

Object.assign(MAQUINAS[0], {
  marca: 'Genie',
  modelo: 'GS-4047',
  descripcion: 'Revisada en nuestro taller antes de venderla o alquilarla. Plataforma eléctrica de tijera, silenciosa y sin emisiones, ideal para trabajos en interior y en exterior sobre suelo firme. Baterías nuevas y sistema hidráulico revisado en 2026.',
  caracteristicas: [
    ['Altura de trabajo', '12 m'],
    ['Altura de la plataforma', '10 m'],
    ['Carga máxima', '350 kg'],
    ['Alimentación', 'Eléctrica'],
    ['Horas de uso', '1.240 h']
  ],
  fotos: ['tijera-12m.jpg', 'taller.jpg', 'articulada-16m.jpg', 'grua-con-operador.jpg']
});

const EJEMPLO_POR_TIPO = {
  plataforma_elevadora: {
    descripcion: 'Plataforma elevadora para trabajos en altura. Se entrega revisada y lista para trabajar.',
    caracteristicas: [['Altura de trabajo', 'Según modelo'], ['Carga máxima', '230 kg'], ['Alimentación', 'Eléctrica']]
  },
  manipulador_telescopico: {
    descripcion: 'Manipulador telescópico para mover cargas en obra. Se entrega revisado y listo para trabajar.',
    caracteristicas: [['Altura de elevación', 'Según modelo'], ['Capacidad de carga', '4.000 kg'], ['Alimentación', 'Diésel']]
  },
  grua: {
    descripcion: 'Grúa autopropulsada para elevación de cargas. El precio se prepara a medida según el trabajo.',
    caracteristicas: [['Capacidad', 'Según modelo'], ['Longitud de pluma', '35 m'], ['Alimentación', 'Diésel']]
  },
  vehiculo_transporte: {
    descripcion: 'Vehículo para el transporte de maquinaria de obra. Se entrega revisado y con la ITV al día.',
    caracteristicas: [['Carga útil', 'Según modelo'], ['Ejes', '3'], ['Alimentación', 'Diésel']]
  }
};

MAQUINAS.forEach((maquina) => {
  const ejemplo = EJEMPLO_POR_TIPO[maquina.tipo];
  maquina.descripcion = maquina.descripcion || ejemplo.descripcion;
  maquina.caracteristicas = maquina.caracteristicas || ejemplo.caracteristicas;
  maquina.fotos = maquina.fotos || [maquina.foto, 'taller.jpg'];
});
