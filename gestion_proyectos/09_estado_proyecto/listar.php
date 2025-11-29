<?php
include("../conexion.php");
$sql = "SELECT ep.id_proyecto, ep.id_estado AS proyecto, e.nombre AS estado
        FROM estado_proyecto ep
        INNER JOIN proyecto p ON ep.id_proyecto = p.id
        INNER JOIN estado e ON ep.id_estado = e.id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Listado de Estado-Proyecto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2>Listado de Estado-Proyecto</h2>
<a href="../login.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
<a href="crear.php" class="btn btn-primary mb-3">Nuevo Estado-Proyecto</a>
<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>Proyecto</th>
<th>Estado</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['proyecto'] ?></td>
<td><?= $row['estado'] ?></td>
<td>
<a href="editar.php?id_proyecto=<?= $row['id_proyecto'] ?>" class="btn btn-sm btn-warning">Editar</a>
<a href="eliminar.php?id_proyecto=<?= $row['id_proyecto'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este registro?')">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</body>
</html>
