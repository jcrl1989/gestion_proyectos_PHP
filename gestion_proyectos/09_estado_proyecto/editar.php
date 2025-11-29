<?php
include("../conexion.php");

$id_proyecto = $_GET['id_proyecto'] ?? null;
if (!$id_proyecto) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_estado = $_POST['id_estado'];
    $sql = "UPDATE estado_proyecto SET id_estado = $id_estado WHERE id_proyecto = $id_proyecto";
    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}

$sql = "SELECT * FROM estado_proyecto WHERE id_proyecto = $id_proyecto";
$result = $conn->query($sql);
$registro = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Estado-Proyecto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2>Editar Estado-Proyecto</h2>
<form method="POST" class="mt-3">
<div class="mb-3">
<label class="form-label">Proyecto</label>
<input type="text" class="form-control" value="<?= $id_proyecto ?>" disabled>
</div>
<div class="mb-3">
<label class="form-label">Estado</label>
<select name="id_estado" class="form-select" required>
<option value="">Seleccionar...</option>
<?php
$res = $conn->query("SELECT id, nombre FROM estado");
while($e = $res->fetch_assoc()):
?>
<option value="<?= $e['id'] ?>" <?= $registro['id_estado'] == $e['id'] ? 'selected' : '' ?>><?= $e['nombre'] ?></option>
<?php endwhile; ?>
</select>
</div>
<button type="submit" class="btn btn-success">Actualizar</button>
<a href="listar.php" class="btn btn-secondary">Volver</a>
</form>
</div>
</body>
</html>
