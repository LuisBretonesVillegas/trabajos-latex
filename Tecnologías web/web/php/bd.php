<?php
/* =====================================================================
   Hermagas SL · Conexión con la base de datos (capa de datos)
   Se usa PDO, la forma estándar de PHP de hablar con una base de datos.
   Uso:
       $fila = consultar_una('SELECT * FROM maquinas WHERE id = ?', [$id]);
   Los «?» se rellenan con la lista de valores: PDO los envía aparte de la
   consulta, así que nunca se pueden colar órdenes SQL desde un formulario
   (inyección SQL). NUNCA hay que pegar valores dentro del texto del SQL.
   ===================================================================== */

/* La conexión se abre la primera vez que se pide y se reutiliza después
   (static guarda el valor entre llamadas). */
function bd(): PDO
{
  static $pdo = null;
  if ($pdo === null) {
    global $CONFIG;
    $c = $CONFIG['bd'];
    $dsn = "mysql:host={$c['servidor']};port={$c['puerto']};dbname={$c['nombre']};charset=utf8mb4";
    $pdo = new PDO($dsn, $c['usuario'], $c['clave'], [
      PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // un error de SQL para el programa y se ve
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // cada fila llega como ['columna' => valor]
      PDO::ATTR_EMULATE_PREPARES   => false,                   // los «?» los resuelve la base de datos de verdad
    ]);
  }
  return $pdo;
}

/* Todas las filas de una consulta */
function consultar(string $sql, array $valores = []): array
{
  $orden = bd()->prepare($sql);
  $orden->execute($valores);
  return $orden->fetchAll();
}

/* Una sola fila, o null si no hay ninguna */
function consultar_una(string $sql, array $valores = []): ?array
{
  $orden = bd()->prepare($sql);
  $orden->execute($valores);
  $fila = $orden->fetch();
  return $fila === false ? null : $fila;
}

/* INSERT, UPDATE o DELETE. Devuelve cuántas filas ha cambiado. */
function ejecutar(string $sql, array $valores = []): int
{
  $orden = bd()->prepare($sql);
  $orden->execute($valores);
  return $orden->rowCount();
}

/* Varias órdenes que tienen que hacerse todas o ninguna (p. ej. crear el
   pedido, sus artículos y el pago). Si algo falla, se deshace todo. */
function en_transaccion(callable $trabajo)
{
  $pdo = bd();
  $pdo->beginTransaction();
  try {
    $resultado = $trabajo($pdo);
    $pdo->commit();
    return $resultado;
  } catch (Throwable $error) {
    $pdo->rollBack();
    throw $error;
  }
}
