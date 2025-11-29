<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Usuarios</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2 class="mb-4">Listado de Usuarios</h2>
<a href="../login.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
<a href="crear.php" class="btn btn-primary mb-3">Nuevo Usuario</a>

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Email</th>
<th>Activo</th>
<th>Avatar</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>
<?php
$sql = "SELECT * FROM usuario ORDER BY id";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()):
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['activo'] ? 'Sí' : 'No' ?></td>
<td><?= $row['ruta_avatar'] ?: '-' ?></td>
<td>
<a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
<a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</body>
</html>
