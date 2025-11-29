<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_entregable = $_POST['id_entregable'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $porcentaje_avance = $_POST['porcentaje_avance'];

    $sql = "INSERT INTO actividad (id_entregable, titulo, descripcion, porcentaje_avance)
            VALUES ($id_entregable, '$titulo', '$descripcion', $porcentaje_avance)";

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
    <title>Nueva Actividad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Crear Nueva Actividad</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Entregable</label>
            <select name="id_entregable" class="form-select" required>
                <option value="">Seleccionar...</option>
                <?php
                $res = $conn->query("SELECT id, titulo FROM entregable");
                while($e = $res->fetch_assoc()):
                ?>
                <option value="<?= $e['id'] ?>"><?= $e['titulo'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Porcentaje de Avance</label>
            <input type="number" name="porcentaje_avance" class="form-control" min="0" max="100" value="0" required>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
