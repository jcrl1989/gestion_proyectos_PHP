<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Presupuestos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2 class="mb-4">Listado de Presupuestos</h2>
<a href="../login.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
<a href="crear.php" class="btn btn-primary mb-3">Nuevo Presupuesto</a>

<?php
$sql = "SELECT p.id, pr.titulo AS proyecto, p.monto_solicitado, p.monto_aprobado, p.estado, p.observaciones, p.periodo_anio, p.fecha_solicitud, p.fecha_aprobacion
        FROM presupuesto p
        INNER JOIN proyecto pr ON p.id_proyecto = pr.id
        ORDER BY p.id DESC";
$result = $conn->query($sql);
?>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Proyecto</th>
            <th>Monto Solicitado</th>
            <th>Monto Aprobado</th>
            <th>Estado</th>
            <th>Observaciones</th>
            <th>Año</th>
            <th>Fecha Solicitud</th>
            <th>Fecha Aprobación</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['proyecto'] ?></td>
            <td><?= $row['monto_solicitado'] ?></td>
            <td><?= $row['monto_aprobado'] ?></td>
            <td><?= $row['estado'] ?></td>
            <td><?= $row['observaciones'] ?></td>
            <td><?= $row['periodo_anio'] ?></td>
            <td><?= $row['fecha_solicitud'] ?></td>
            <td><?= $row['fecha_aprobacion'] ?></td>
            <td>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este presupuesto?')">Eliminar</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</div>
</body>
</html>
