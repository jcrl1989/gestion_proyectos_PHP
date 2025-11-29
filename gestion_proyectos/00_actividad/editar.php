<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_entregable = $_POST['id_entregable'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $porcentaje_avance = $_POST['porcentaje_avance'];

    $sql = "UPDATE actividad SET 
                id_entregable = $id_entregable,
                titulo = '$titulo',
                descripcion = '$descripcion',
                porcentaje_avance = $porcentaje_avance
            WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}

$sql = "SELECT * FROM actividad WHERE id = $id";
$result = $conn->query($sql);
$actividad = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Actividad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Editar Actividad</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Entregable</label>
            <select name="id_entregable" class="form-select" required>
                <option value="">Seleccionar...</option>
                <?php
                $res = $conn->query("SELECT id, titulo FROM entregable");
                while($e = $res->fetch_assoc()):
                ?>
                <option value="<?= $e['id'] ?>" <?= $actividad['id_entregable'] == $e['id'] ? 'selected' : '' ?>><?= $e['titulo'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" value="<?= $actividad['titulo'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"><?= $actividad['descripcion'] ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Porcentaje de Avance</label>
            <input type="number" name="porcentaje_avance" class="form-control" min="0" max="100" value="<?= $actividad['porcentaje_avance'] ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
