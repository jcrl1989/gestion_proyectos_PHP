<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Listado de Responsables</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">Listado de Responsables</h2>
    <a href="../login.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
    <a href="crear.php" class="btn btn-primary mb-3">Nuevo Responsable</a>

    <?php
    $sql = "SELECT r.id, r.nombre, tr.titulo AS tipo_responsable, u.email AS usuario
        FROM responsable r
        INNER JOIN tipo_responsable tr ON r.id_tipo_responsable = tr.id
        INNER JOIN usuario u ON r.id_usuario = u.id
        ORDER BY r.id";

    $result = $conn->query($sql);
    ?>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo de Responsable</th>
                <th>Usuario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['tipo_responsable'] ?></td>
                <td><?= $row['usuario'] ?></td>
                <td>
                    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este responsable?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
