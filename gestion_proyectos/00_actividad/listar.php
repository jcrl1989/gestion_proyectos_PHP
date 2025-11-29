<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Actividades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">Listado de Actividades</h2>
    <a href="../login.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
    <a href="crear.php" class="btn btn-primary mb-3">Nueva Actividad</a>

    <?php
    $sql = "SELECT a.id, a.titulo, a.descripcion, a.porcentaje_avance, e.titulo AS entregable
            FROM actividad a
            INNER JOIN entregable e ON a.id_entregable = e.id
            ORDER BY a.id";
    $result = $conn->query($sql);
    ?>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Porcentaje Avance</th>
                <th>Entregable</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['titulo'] ?></td>
                <td><?= $row['descripcion'] ?></td>
                <td><?= $row['porcentaje_avance'] ?>%</td>
                <td><?= $row['entregable'] ?></td>
                <td>
                    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar esta actividad?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
