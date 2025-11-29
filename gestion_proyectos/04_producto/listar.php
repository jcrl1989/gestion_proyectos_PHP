<?php
require_once __DIR__ . '/../conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Productos y Entregables</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2 class="mb-4">Listado de Productos y Entregables</h2>
  <!-- Botón para volver al index -->
  <a href="../index.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
  <a href="login.php" class="btn btn-primary mb-3">Nuevo Producto</a>

  <?php
  $sql = "SELECT p.id, p.codigo, p.titulo, t.nombre AS tipo, p.descripcion
          FROM producto p
          INNER JOIN tipo_producto t ON p.id_tipo_producto = t.id
          ORDER BY p.id";
  $result = $conn->query($sql);
  ?>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Título</th>
        <th>Tipo</th>
        <th>Descripción</th>
        <th>Entregables Asociados</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <?php
        $entregables = $conn->query("
          SELECT e.titulo 
          FROM producto_entregable pe 
          INNER JOIN entregable e ON pe.id_entregable = e.id 
          WHERE pe.id_producto = {$row['id']}
        ");
        $lista = [];
        while($e = $entregables->fetch_assoc()) $lista[] = $e['titulo'];
      ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['codigo'] ?></td>
        <td><?= $row['titulo'] ?></td>
        <td><?= $row['tipo'] ?></td>
        <td><?= $row['descripcion'] ?></td>
        <td><?= implode(', ', $lista) ?: '—' ?></td>
        <td>
          <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
          <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
