<?php
include("../conexion.php");

$id_meta = $_GET['id_meta'] ?? null;
$id_proyecto = $_GET['id_proyecto'] ?? null;

if (!$id_meta || !$id_proyecto) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_id_meta = $_POST['id_meta'];
    $new_id_proyecto = $_POST['id_proyecto'];
    $fecha_asociacion = $_POST['fecha_asociacion'];

    $sql = "UPDATE meta_proyecto SET 
                id_meta = $new_id_meta,
                id_proyecto = $new_id_proyecto,
                fecha_asociacion = '$fecha_asociacion'
            WHERE id_meta = $id_meta AND id_proyecto = $id_proyecto";

    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}

$sql = "SELECT * FROM meta_proyecto WHERE id_meta = $id_meta AND id_proyecto = $id_proyecto";
$result = $conn->query($sql);
$meta_proyecto = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Meta-Proyecto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Editar Asociación Meta-Proyecto</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Meta Estratégica</label>
            <select name="id_meta" class="form-select" required>
                <option value="">Seleccionar...</option>
                <?php
                $res = $conn->query("SELECT id, titulo FROM meta_estrategica");
                while($m = $res->fetch_assoc()):
                ?>
                <option value="<?= $m['id'] ?>" <?= $meta_proyecto['id_meta'] == $m['id'] ? 'selected' : '' ?>><?= $m['titulo'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Proyecto</label>
            <select name="id_proyecto" class="form-select" required>
                <option value="">Seleccionar...</option>
                <?php
                $res = $conn->query("SELECT id, nombre FROM proyecto");
                while($p = $res->fetch_assoc()):
                ?>
                <option value="<?= $p['id'] ?>" <?= $meta_proyecto['id_proyecto'] == $p['id'] ? 'selected' : '' ?>><?= $p['nombre'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de Asociación</label>
            <input type="date" name="fecha_asociacion" class="form-control" value="<?= $meta_proyecto['fecha_asociacion'] ?>" required>
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
