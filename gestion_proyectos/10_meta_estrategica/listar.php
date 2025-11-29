<?php
include("../conexion.php");
$sql = "SELECT m.id, o.titulo AS objetivo, m.titulo, m.descripcion 
        FROM meta_estrategica m
        INNER JOIN objetivo_estrategico o ON m.id_obj = o.id
        ORDER BY m.id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Listado de Metas Estratégicas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2>Listado de Metas Estratégicas</h2>
<a href="../login.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
<a href="crear.php" class="btn btn-primary mb-3">Nueva Meta Estratégica</a>
<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Objetivo Estratégico</th>
<th>Título</th>
<th>Descripción</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['objetivo'] ?></td>
<td><?= $row['titulo'] ?></td>
<td><?= $row['descripcion'] ?></td>
<td>
<a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
<a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar esta meta estratégica?')">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</body>
</html>
