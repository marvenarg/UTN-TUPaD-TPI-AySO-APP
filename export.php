<?php
require __DIR__.'/includes/dbcon.php';
require __DIR__.'/includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  http_response_code(405);
  exit('Método no permitido');
}

$formato = strtolower($_GET['formato'] ?? 'csv');
$buscar = trim($_GET['q'] ?? '');

$rows = get_notas($pdo, $buscar);
exportar($rows, $formato, 'notas');
?>
