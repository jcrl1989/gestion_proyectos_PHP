<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: listar.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_obj = $_POST['id_obj'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];

    $sql = "UPDATE meta_estrategica SET id_obj=$id_obj, titulo='$titulo', descripcion='$descripcion' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}

$sql = "SELECT * FROM meta_estrategica WHERE id=$id";
$result = $conn->query($sql);
$meta = $result->fetch_assoc();
$obj_result = $conn->query("SELECT id, titulo FROM objetivo_estrategico");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Meta Estratégica</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2>Editar Meta Estratégica</h2>
<form method="POST" class="mt-3">
<div class="mb-3">
<label class="form-label">Objetivo Estratégico</label>
<select name="id_obj" class="form-select" required>
<option value="">Seleccionar...</option>
<?php while($obj = $obj_result->fetch_assoc()): ?>
<option value="<?= $obj['id'] ?>" <?= $meta['id_obj'] == $obj['id'] ? 'selected' : '' ?>><?= $obj['titulo'] ?></option>
<?php endwhile; ?>
</select>
</div>
<div class="mb-3">
<label class="form-label">Título</label>
<input type="text" name="titulo" class="form-control" value="<?= $meta['titulo'] ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Descripción</label>
<textarea name="descripcion" class="form-control" rows="3"><?= $meta['descripcion'] ?></textarea>
</div>
<button type="submit" class="btn btn-success">Actualizar</button>
<a href="listar.php" class="btn btn-secondary">Volver</a>
</form>
</div>
</body>
</html>
