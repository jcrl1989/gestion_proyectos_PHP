<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Archivos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2 class="mb-4">Listado de Archivos</h2>

  <a href="../login.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
  <a href="crear.php" class="btn btn-primary mb-3">Nuevo Archivo</a>

  <?php
  $sql = "SELECT a.id, a.ruta, a.nombre, a.tipo, a.fecha, u.email AS usuario
          FROM archivo a
          INNER JOIN usuario u ON a.id_usuario = u.id
          ORDER BY a.id";
  $result = $conn->query($sql);
  ?>

  <table class="table table-bordered table-hover">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Ruta</th>
        <th>Tipo</th>
        <th>Fecha</th>
        <th>Usuario</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nombre'] ?></td>
        <td><?= $row['ruta'] ?></td>
        <td><?= $row['tipo'] ?></td>
        <td><?= $row['fecha'] ?></td>
        <td><?= $row['usuario'] ?></td>
        <td>
          <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
          <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este archivo?')">Eliminar</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
