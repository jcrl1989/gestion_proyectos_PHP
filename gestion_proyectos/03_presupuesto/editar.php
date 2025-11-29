<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_proyecto = $_POST['id_proyecto'];
    $monto_solicitado = $_POST['monto_solicitado'];
    $monto_aprobado = $_POST['monto_aprobado'] ?: 'NULL';
    $estado = $_POST['estado'];
    $observaciones = $_POST['observaciones'];
    $periodo_anio = $_POST['periodo_anio'] ?: 'NULL';
    $fecha_solicitud = $_POST['fecha_solicitud'];
    $fecha_aprobacion = $_POST['fecha_aprobacion'] ?: 'NULL';

    $sql = "UPDATE presupuesto SET
                id_proyecto = $id_proyecto,
                monto_solicitado = $monto_solicitado,
                monto_aprobado = $monto_aprobado,
                estado = '$estado',
                observaciones = '$observaciones',
                periodo_anio = $periodo_anio,
                fecha_solicitud = '$fecha_solicitud',
                fecha_aprobacion = ".($fecha_aprobacion=='NULL'?'NULL':"'$fecha_aprobacion'")."
            WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}

$result = $conn->query("SELECT * FROM presupuesto WHERE id = $id");
$presupuesto = $result->fetch_assoc();
$proyectos = $conn->query("SELECT id, titulo FROM proyecto");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Presupuesto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2>Editar Presupuesto</h2>
<form method="POST" class="mt-3">
    <div class="mb-3">
        <label class="form-label">Proyecto</label>
        <select name="id_proyecto" class="form-select" required>
            <?php while($p = $proyectos->fetch_assoc()): ?>
                <option value="<?= $p['id'] ?>" <?= $presupuesto['id_proyecto'] == $p['id'] ? 'selected' : '' ?>>
                    <?= $p['titulo'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Monto Solicitado</label>
        <input type="number" step="0.01" name="monto_solicitado" class="form-control" value="<?= $presupuesto['monto_solicitado'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Monto Aprobado</label>
        <input type="number" step="0.01" name="monto_aprobado" class="form-control" value="<?= $presupuesto['monto_aprobado'] ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select" required>
            <option value="Pendiente" <?= $presupuesto['estado']=='Pendiente'?'selected':'' ?>>Pendiente</option>
            <option value="Aprobado" <?= $presupuesto['estado']=='Aprobado'?'selected':'' ?>>Aprobado</option>
            <option value="Rechazado" <?= $presupuesto['estado']=='Rechazado'?'selected':'' ?>>Rechazado</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Observaciones</label>
        <textarea name="observaciones" class="form-control" rows="2"><?= $presupuesto['observaciones'] ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Año del Presupuesto</label>
        <input type="number" name="periodo_anio" class="form-control" value="<?= $presupuesto['periodo_anio'] ?>">
    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Fecha Solicitud</label>
            <input type="date" name="fecha_solicitud" class="form-control" value="<?= $presupuesto['fecha_solicitud'] ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Fecha Aprobación</label>
            <input type="date" name="fecha_aprobacion" class="form-control" value="<?= $presupuesto['fecha_aprobacion'] ?>">
        </div>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="listar.php" class="btn btn-secondary">Volver</a>
</form>
</div>
</body>
</html>
