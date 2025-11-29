<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_var = $_POST['id_var'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];

    $sql = "UPDATE objetivo_estrategico SET 
                id_var = $id_var,
                titulo = '$titulo',
                descripcion = '$descripcion'
            WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}

$sql = "SELECT * FROM objetivo_estrategico WHERE id = $id";
$result = $conn->query($sql);
$obj = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Objetivo Estratégico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Editar Objetivo Estratégico</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Variable Estratégica</label>
            <select name="id_var" class="form-select" required>
                <option value="">Seleccionar...</option>
                <?php
                $res = $conn->query("SELECT id, titulo FROM variable_estrategica");
                while($v = $res->fetch_assoc()):
                ?>
                <option value="<?= $v['id'] ?>" <?= $obj['id_var'] == $v['id'] ? 'selected' : '' ?>><?= $v['titulo'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" value="<?= $obj['titulo'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"><?= $obj['descripcion'] ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
