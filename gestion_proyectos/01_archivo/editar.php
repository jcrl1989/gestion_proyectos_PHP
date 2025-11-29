<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_POST['id_usuario'];
    $ruta = $_POST['ruta'];
    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $fecha = $_POST['fecha'];

    $sql = "UPDATE archivo SET 
                id_usuario = $id_usuario,
                ruta = '$ruta',
                nombre = '$nombre',
                tipo = '$tipo',
                fecha = '$fecha'
            WHERE id = $id";
    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}

$sql = "SELECT * FROM archivo WHERE id = $id";
$result = $conn->query($sql);
$archivo = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Archivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Editar Archivo</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Usuario</label>
            <select name="id_usuario" class="form-select" required>
                <?php
                $usuarios = $conn->query("SELECT id, email FROM usuario");
                while($u = $usuarios->fetch_assoc()):
                ?>
                <option value="<?= $u['id'] ?>" <?= $archivo['id_usuario'] == $u['id'] ? 'selected' : '' ?>>
                    <?= $u['email'] ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Ruta</label>
            <input type="text" name="ruta" class="form-control" value="<?= $archivo['ruta'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= $archivo['nombre'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tipo</label>
            <input type="text" name="tipo" class="form-control" value="<?= $archivo['tipo'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="fecha" class="form-control" value="<?= $archivo['fecha'] ?>">
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
