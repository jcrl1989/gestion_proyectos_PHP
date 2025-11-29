<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_proyecto = $_POST['id_proyecto'];
    $monto_solicitado = $_POST['monto_solicitado'];
    $monto_aprobado = $_POST['monto_aprobado'] ?: 'NULL';
    $estado = $_POST['estado'];
    $observaciones = $_POST['observaciones'];
    $periodo_anio = $_POST['periodo_anio'] ?: 'NULL';
    $fecha_solicitud = $_POST['fecha_solicitud'];
    $fecha_aprobacion = $_POST['fecha_aprobacion'] ?: 'NULL';

    $sql = "INSERT INTO presupuesto (id_proyecto, monto_solicitado, monto_aprobado, estado, observaciones, periodo_anio, fecha_solicitud, fecha_aprobacion)
            VALUES ($id_proyecto, $monto_solicitado, $monto_aprobado, '$estado', '$observaciones', $periodo_anio, '$fecha_solicitud', ".($fecha_aprobacion=='NULL'?'NULL':"'$fecha_aprobacion'").")";

    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

$proyectos = $conn->query("SELECT id, titulo FROM proyecto");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nuevo Presupuesto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2>Nuevo Presupuesto</h2>
<form method="POST" class="mt-3">
    <div class="mb-3">
        <label class="form-label">Proyecto</label>
        <select name="id_proyecto" class="form-select" required>
            <option value="">Seleccionar proyecto...</option>
            <?php while($p = $proyectos->fetch_assoc()): ?>
                <option value="<?= $p['id'] ?>"><?= $p['titulo'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Monto Solicitado</label>
        <input type="number" step="0.01" name="monto_solicitado" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Monto Aprobado</label>
        <input type="number" step="0.01" name="monto_aprobado" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select" required>
            <option value="Pendiente">Pendiente</option>
            <option value="Aprobado">Aprobado</option>
            <option value="Rechazado">Rechazado</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Observaciones</label>
        <textarea name="observaciones" class="form-control" rows="2"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Año del Presupuesto</label>
        <input type="number" name="periodo_anio" class="form-control">
    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Fecha Solicitud</label>
            <input type="date" name="fecha_solicitud" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Fecha Aprobación</label>
            <input type="date" name="fecha_aprobacion" class="form-control">
        </div>
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="listar.php" class="btn btn-secondary">Volver</a>
</form>
</div>
</body>
</html>
