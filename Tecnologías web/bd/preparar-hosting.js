/* =====================================================================
   Hermagas SL · Copia de la base de datos para el hosting
   Uso (desde la carpeta «Tecnologías web»):
       node bd/preparar-hosting.js
   Escribe bd/hermagas-hosting.sql, que se importa en el phpMyAdmin del
   hosting (InfinityFree) con la base de datos del hosting seleccionada.

   Qué cambia respecto a bd/hermagas.sql:
   - Quita DROP DATABASE, CREATE DATABASE y USE: en un hosting compartido
     la base de datos la crea el panel, con el nombre que él decide, y no
     hay permiso para crearla ni borrarla.
   - Añade al principio un DROP TABLE de cada tabla (con las claves ajenas
     desactivadas un momento), para poder volver a importarla encima de
     una importación anterior sin borrar nada a mano. OJO: borra los datos
     que hubiera en el hosting.
   bd/hermagas-hosting.sql no se sube a git: se genera siempre de nuevo.
   ===================================================================== */

'use strict';

const fs = require('fs');
const path = require('path');

const origen = path.join(__dirname, 'hermagas.sql');
const destino = path.join(__dirname, 'hermagas-hosting.sql');

const lineas = fs.readFileSync(origen, 'utf8').split(/\r?\n/);
const sobran = /^(DROP DATABASE|CREATE DATABASE|USE )/i;
const quitadas = lineas.filter((linea) => sobran.test(linea));
if (quitadas.length !== 3) {
  throw new Error(`Se esperaban 3 líneas DROP/CREATE DATABASE y USE, hay ${quitadas.length}. Revisar bd/hermagas.sql.`);
}

/* Nombres de las tablas, en el orden en que se crean */
const tablas = lineas
  .map((linea) => /^CREATE TABLE\s+`?(\w+)`?/i.exec(linea))
  .filter(Boolean)
  .map((partes) => partes[1]);

const cabecera = [
  '-- Copia de bd/hermagas.sql para el hosting, hecha con bd/preparar-hosting.js.',
  '-- No se edita a mano: se cambia bd/hermagas.sql y se vuelve a generar.',
  '-- Importarla con la base de datos del hosting seleccionada. BORRA sus tablas.',
  '',
  'SET NAMES utf8mb4;',
  'SET FOREIGN_KEY_CHECKS = 0;',
  ...tablas.map((tabla) => `DROP TABLE IF EXISTS ${tabla};`),
  'SET FOREIGN_KEY_CHECKS = 1;',
  '',
];

const cuerpo = lineas.filter((linea) => !sobran.test(linea));
fs.writeFileSync(destino, [...cabecera, ...cuerpo].join('\n'), 'utf8');
console.log(`Escrito ${path.relative(process.cwd(), destino)}: ${tablas.length} tablas.`);
