<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_meta = $_POST['id_meta'];
    $id_proyecto = $_POST['id_proyecto'];
    $fecha_asociacion = $_POST['fecha_asociacion'];

    $sql = "INSERT INTO meta_proyecto (id_meta, id_proyecto, fecha_asociacion)
            VALUES ($id_meta, $id_proyecto, '$fecha_asociacion')";

    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nuevo Meta-Proyecto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Asociar Meta a Proyecto</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Meta Estratégica</label>
            <select name="id_meta" class="form-select" required>
                <option value="">Seleccionar...</option>
                <?php
                $res = $conn->query("SELECT id, titulo FROM meta_estrategica");
                while($m = $res->fetch_assoc()):
                ?>
                <option value="<?= $m['id'] ?>"><?= $m['titulo'] ?></option>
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
                <option value="<?= $p['id'] ?>"><?= $p['nombre'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de Asociación</label>
            <input type="date" name="fecha_asociacion" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
