<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Listado de Meta-Proyecto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">Listado de Meta-Proyecto</h2>
    <a href="../login.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
    <a href="crear.php" class="btn btn-primary mb-3">Nueva Asociación</a>

    <?php
    $sql = "SELECT mp.id_meta, mp.id_proyecto, mp.fecha_asociacion,
                   m.titulo AS meta
            FROM meta_proyecto mp
            INNER JOIN meta_estrategica m ON mp.id_meta = m.id
            INNER JOIN proyecto p ON mp.id_proyecto = p.id
            ORDER BY mp.id_meta, mp.id_proyecto";
    $result = $conn->query($sql);
    ?>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Meta</th>
                <th>Proyecto</th>
                <th>Fecha Asociación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['meta'] ?></td>
                <td><?= $row['proyecto'] ?></td>
                <td><?= $row['fecha_asociacion'] ?></td>
                <td>
                    <a href="editar.php?id_meta=<?= $row['id_meta'] ?>&id_proyecto=<?= $row['id_proyecto'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="eliminar.php?id_meta=<?= $row['id_meta'] ?>&id_proyecto=<?= $row['id_proyecto'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar esta asociación?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
