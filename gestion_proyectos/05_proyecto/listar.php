<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Proyectos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2 class="mb-4">Listado de Proyectos y Microproyectos</h2>
  <!-- Botón para volver al index -->
  <a href="../login.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
  <a href="crear.php" class="btn btn-primary mb-3">Nuevo Proyecto</a>

  <?php
  $sql = "SELECT p.id, p.codigo, p.titulo, t.nombre AS tipo, r.nombre AS responsable, p.id_proyecto_padre
          FROM proyecto p
          INNER JOIN tipo_proyecto t ON p.id_tipo_proyecto = t.id
          INNER JOIN responsable r ON p.id_responsable = r.id
          ORDER BY p.id_proyecto_padre, p.id";
  $result = $conn->query($sql);
  ?>

  <table class="table table-bordered table-hover">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Título</th>
        <th>Tipo</th>
        <th>Responsable</th>
        <th>Tipo Proyecto</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['codigo'] ?></td>
        <td><?= $row['titulo'] ?></td>
        <td><?= $row['tipo'] ?></td>
        <td><?= $row['responsable'] ?></td>
        <td><?= $row['id_proyecto_padre'] ? 'Microproyecto' : 'Proyecto principal' ?></td>
        <td>
          <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
          <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este proyecto?')">Eliminar</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
