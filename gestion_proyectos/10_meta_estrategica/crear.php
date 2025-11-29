<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_obj = $_POST['id_obj'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];

    $sql = "INSERT INTO meta_estrategica (id_obj, titulo, descripcion) VALUES ($id_obj, '$titulo', '$descripcion')";
    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

$obj_result = $conn->query("SELECT id, titulo FROM objetivo_estrategico");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nueva Meta Estratégica</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2>Crear Meta Estratégica</h2>
<form method="POST" class="mt-3">
<div class="mb-3">
<label class="form-label">Objetivo Estratégico</label>
<select name="id_obj" class="form-select" required>
<option value="">Seleccionar...</option>
<?php while($obj = $obj_result->fetch_assoc()): ?>
<option value="<?= $obj['id'] ?>"><?= $obj['titulo'] ?></option>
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
<button type="submit" class="btn btn-success">Guardar</button>
<a href="listar.php" class="btn btn-secondary">Volver</a>
</form>
</div>
</body>
</html>
