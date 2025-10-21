<?php
/**
 * Archivo de conexión a la base de datos (MariaDB / MySQL)
 * Requiere crear previamente la base y usuario, por ejemplo:
 *
 * CREATE DATABASE notasdb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
 * CREATE USER 'notas_user'@'localhost' IDENTIFIED BY 'clave_segura';
 * GRANT ALL PRIVILEGES ON notasdb.* TO 'notas_user'@'localhost';
 * FLUSH PRIVILEGES;
 */

$db_host = 'localhost';         // o la IP del servidor MariaDB
$db_name = 'notasdb';           // nombre de la base
$db_user = 'nuser';        // usuario de la base
$db_pass = 'cl4ve_s3gura';      // contraseña del usuario

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
  $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
  http_response_code(500);
  echo "<h2>Error de conexión a la base de datos</h2>";
  echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
  exit;
}
?>
