<?php
require __DIR__.'/includes/dbcon.php';
require __DIR__.'/includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Método no permitido');
}

$alumno = trim($_POST['alumno'] ?? '');
$materia = trim($_POST['materia'] ?? '');
$nota = normalizar_decimal($_POST['nota'] ?? '');
$fecha = trim($_POST['fecha'] ?? date('Y-m-d'));

if ($alumno && $materia && validar_nota($nota, 0, 10)) {
  guardar_nota($pdo, $alumno, $materia, $nota, $fecha);
}

header('Location: index.php');
exit;
?>
