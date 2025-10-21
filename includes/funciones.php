<?php
function normalizar_decimal($valor) {
  $valor = trim((string)$valor);
  if ($valor === '') return $valor;
  if (preg_match('/^-?\d{1,3}(\.\d{3})*,\d+$/', $valor) || strpos($valor, ',') !== false) {
    $valor = str_replace(['.', ','], ['', '.'], $valor);
  }
  return $valor;
}

function validar_nota($nota, $min = 0, $max = 10) {
  if ($nota === '' || !is_numeric($nota)) return false;
  $n = (float)$nota;
  return $n >= $min && $n <= $max;
}

function guardar_nota(PDO $pdo, string $alumno, string $materia, $nota, string $fecha): bool {
  $stmt = $pdo->prepare("INSERT INTO notas (alumno, materia, nota, fecha) VALUES (?,?,?,?)");
  return $stmt->execute([$alumno, $materia, $nota, $fecha]);
}

function get_notas(PDO $pdo, string $buscar = ''): array {
  $where = '';
  $params = [];
  if ($buscar !== '') {
    $where = 'WHERE alumno LIKE ? OR materia LIKE ?';
    $like = "%$buscar%";
    $params = [$like, $like];
  }
  $sql = "SELECT id, alumno, materia, nota, fecha, creado_en
          FROM notas $where
          ORDER BY fecha DESC, id DESC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  return $stmt->fetchAll();
}

function formato_decimal_ar($numero, $decimales = 2) {
  if (!is_numeric($numero)) return $numero;
  return number_format((float)$numero, $decimales, ',', '.');
}

/**
 * Exporta en CSV / TXT / XLSX / ODS.
 * - XLSX y ODS requieren: composer require phpoffice/phpspreadsheet
 */
function exportar(array $rows, string $formato = 'csv', string $filenameBase = 'notas') {
  $filename = $filenameBase . '_' . date('Ymd_His');
  $formato = strtolower($formato);

  switch ($formato) {
    case 'txt':
      header('Content-Type: text/plain; charset=utf-8');
      header("Content-Disposition: attachment; filename={$filename}.txt");
      echo "ID\tAlumno\tMateria\tNota\tFecha\tCreado\n";
      foreach ($rows as $r) {
        echo implode("\t", [
          $r['id'], $r['alumno'], $r['materia'],
          formato_decimal_ar($r['nota']), $r['fecha'], $r['creado_en']
        ]) . "\n";
      }
      break;

    case 'xlsx':
    case 'ods':
      $autoload = __DIR__ . '/../vendor/autoload.php';
      if (!file_exists($autoload)) {
        // Si no está PhpSpreadsheet, caemos a CSV
        exportar($rows, 'csv', $filenameBase);
        return;
      }
      require $autoload;

      $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();

      // Encabezados
      $sheet->fromArray(['ID','Alumno','Materia','Nota','Fecha','Creado'], NULL, 'A1');

      // Datos
      $i = 2;
      foreach ($rows as $r) {
        $sheet->fromArray([
          $r['id'],
          $r['alumno'],
          $r['materia'],
          (float)$r['nota'], // numérico en la planilla
          $r['fecha'],
          $r['creado_en']
        ], NULL, 'A'.$i++);
      }

      // Auto-size columnas
      foreach (range('A','F') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
      }

      if ($formato === 'xlsx') {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename={$filename}.xlsx");
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
      } else { // ods
        header('Content-Type: application/vnd.oasis.opendocument.spreadsheet');
        header("Content-Disposition: attachment; filename={$filename}.ods");
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Ods($spreadsheet);
      }
      $writer->save('php://output');
      break;

    case 'csv':
    default:
      header('Content-Type: text/csv; charset=utf-8');
      header("Content-Disposition: attachment; filename={$filename}.csv");
      echo "\xEF\xBB\xBF"; // BOM para Excel
      $out = fopen('php://output', 'w');
      $delim = ';'; // separador recomendado en AR
      fputcsv($out, ['ID','Alumno','Materia','Nota','Fecha','Creado'], $delim);
      foreach ($rows as $r) {
        fputcsv($out, [
          $r['id'], $r['alumno'], $r['materia'],
          formato_decimal_ar($r['nota']), $r['fecha'], $r['creado_en']
        ], $delim);
      }
      fclose($out);
  }
}
?>
