<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Listado de Entregables</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2 class="mb-4">Listado de Entregables</h2>
<a href="../login.php" class="btn btn-secondary mb-3">Volver al Inicio</a>
<a href="crear.php" class="btn btn-primary mb-3">Nuevo Entregable</a>

<?php
$sql = "SELECT e.id, e.codigo, e.titulo, e.fecha_inicio, e.fecha_fin_prevista, e.fecha_finalizacion
        FROM entregable e
        ORDER BY e.id";
$result = $conn->query($sql);
?>

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Código</th>
    <th>Título</th>
    <th>Fecha inicio</th>
    <th>Fecha fin prevista</th>
    <th>Fecha finalización</th>
    <th>Productos asociados</th>
    <th>Responsables asociados</th>
    <th>Acciones</th>
</tr>
</thead>
<tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['codigo'] ?></td>
    <td><?= $row['titulo'] ?></td>
    <td><?= $row['fecha_inicio'] ?></td>
    <td><?= $row['fecha_fin_prevista'] ?></td>
    <td><?= $row['fecha_finalizacion'] ?></td>
    <td>
<?php
$prod = $conn->query("SELECT p.titulo FROM producto p 
                      INNER JOIN producto_entregable pe ON p.id=pe.id_producto 
                      WHERE pe.id_entregable=".$row['id']);
while($p = $prod->fetch_assoc()) echo $p['titulo']."<br>";
?>
</td>

    <td>
        <?php
        $resp = $conn->query("SELECT r.nombre FROM responsable r 
                              INNER JOIN responsable_entregable re ON r.id=re.id_responsable 
                              WHERE re.id_entregable=".$row['id']);
        while($r = $resp->fetch_assoc()) echo $r['nombre']."<br>";
        ?>
    </td>
    <td>
        <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
        <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este entregable?')">Eliminar</a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</body>
</html>
