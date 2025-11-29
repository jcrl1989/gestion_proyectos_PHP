<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_var = $_POST['id_var'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];

    $sql = "INSERT INTO objetivo_estrategico (id_var, titulo, descripcion)
            VALUES ($id_var, '$titulo', '$descripcion')";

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
<title>Nuevo Objetivo Estratégico</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Crear Objetivo Estratégico</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Variable Estratégica</label>
            <select name="id_var" class="form-select" required>
                <option value="">Seleccionar...</option>
                <?php
                $res = $conn->query("SELECT id, titulo FROM variable_estrategica");
                while($v = $res->fetch_assoc()):
                ?>
                <option value="<?= $v['id'] ?>"><?= $v['titulo'] ?></option>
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
