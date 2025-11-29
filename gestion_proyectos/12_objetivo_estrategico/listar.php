<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Objetivos Estratégicos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">Listado de Objetivos Estratégicos</h2>
    <a href="../login.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
    <a href="crear.php" class="btn btn-primary mb-3">Nuevo Objetivo</a>

    <?php
    $sql = "SELECT o.id, o.titulo, o.descripcion, v.titulo AS variable
            FROM objetivo_estrategico o
            INNER JOIN variable_estrategica v ON o.id_var = v.id
            ORDER BY o.id";
    $result = $conn->query($sql);
    ?>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Variable Estratégica</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['titulo'] ?></td>
                <td><?= $row['descripcion'] ?></td>
                <td><?= $row['variable'] ?></td>
                <td>
                    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este objetivo?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
