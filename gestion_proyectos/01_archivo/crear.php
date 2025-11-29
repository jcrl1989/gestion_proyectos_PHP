<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_POST['id_usuario'];
    $ruta = $_POST['ruta'];
    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $fecha = $_POST['fecha'];

    $sql = "INSERT INTO archivo (id_usuario, ruta, nombre, tipo, fecha) 
            VALUES ($id_usuario, '$ruta', '$nombre', '$tipo', '$fecha')";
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
    <title>Nuevo Archivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Nuevo Archivo</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Usuario</label>
            <select name="id_usuario" class="form-select" required>
                <option value="">Seleccionar...</option>
                <?php
                $usuarios = $conn->query("SELECT id, email FROM usuario");
                while($u = $usuarios->fetch_assoc()):
                ?>
                <option value="<?= $u['id'] ?>"><?= $u['email'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Ruta</label>
            <input type="text" name="ruta" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tipo</label>
            <input type="text" name="tipo" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="fecha" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
