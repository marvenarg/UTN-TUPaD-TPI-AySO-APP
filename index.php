<?php
# Se importan las librerias requeridas
require __DIR__.'/includes/dbcon.php';
require __DIR__.'/includes/funciones.php';

$buscar = trim($_GET['q'] ?? '');
$filas = get_notas($pdo, $buscar);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema de Registro de Notas</title>
  <link rel="stylesheet" href="estilos/estilos.css">
</head>
<body>
  <header>
    <h1>Sistema de Registro de Notas</h1>
  </header>

  <main>
    <section class="formulario">
      <h2>Ingresar nueva nota</h2>
      <form method="post" action="guardar.php">
        <label>Alumno</label>
        <input type="text" name="alumno" required>

        <label>Materia</label>
        <input type="text" name="materia" required>

        <label>Nota</label>
        <input type="number" name="nota" step="0.01" required>

        <label>Fecha</label>
        <input type="date" name="fecha" value="<?=date('Y-m-d')?>">

        <button type="submit">Guardar</button>
      </form>
    </section>

    <section class="tabla">
      <h2>Listado de notas</h2>
      <form class="busqueda" method="get">
        <input type="text" name="q" placeholder="Buscar alumno o materia" value="<?=htmlspecialchars($buscar)?>">
        <button type="submit">Buscar</button>
      </form>

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Alumno</th>
            <th>Materia</th>
            <th>Nota</th>
            <th>Fecha</th>
            <th>Creado</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($filas as $f): ?>
          <tr>
            <td><?= (int)$f['id'] ?></td>
            <td><?= htmlspecialchars($f['alumno']) ?></td>
            <td><?= htmlspecialchars($f['materia']) ?></td>
            <td><?= htmlspecialchars(formato_decimal_ar($f['nota'])) ?></td>
            <td><?= htmlspecialchars($f['fecha']) ?></td>
            <td><?= htmlspecialchars($f['creado_en']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$filas): ?>
          <tr><td colspan="6">No hay registros</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
<!---
      <div class="exportaciones">
        <a href="export.php?formato=csv">Exportar CSV</a>
        <a href="export.php?formato=txt">Exportar TXT</a>
        <a href="export.php?formato=xlsx">Exportar Excel</a>
      </div>
--->
      <div class="exportaciones">
        <a href="export.php?formato=csv">Exportar CSV</a>
        <a href="export.php?formato=txt">Exportar TXT</a>
        <a href="export.php?formato=xlsx">Exportar Excel (XLSX)</a>
        <a href="export.php?formato=ods">Exportar LibreOffice (ODS)</a>
      </div>

    </section>
  </main>

  <footer>
    <p>© <?=date('Y')?> Sistema de Notas</p>
    <p> Materia: Arquitectura y Sistemas Operativos</p>
    <p> Alumnos: Marcelo Ventura, Xavier Vergara</p>
  </footer>
</body>
</html>
