<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
    $activo = $_POST['activo'] ? 1 : 0;
    $ruta_avatar = $_POST['ruta_avatar'] ?: NULL;

    $sql = "INSERT INTO usuario (email, contrasena, activo, ruta_avatar) 
            VALUES ('$email', '$contrasena', $activo, " . ($ruta_avatar ? "'$ruta_avatar'" : "NULL") . ")";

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
<title>Nuevo Usuario</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Crear Usuario</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="contrasena" class="form-control" required>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="activo" class="form-check-input" checked>
            <label class="form-check-label">Activo</label>
        </div>
        <div class="mb-3">
            <label class="form-label">Ruta Avatar (opcional)</label>
            <input type="text" name="ruta_avatar" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
