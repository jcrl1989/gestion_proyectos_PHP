<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $contrasena = $_POST['contrasena'] ? password_hash($_POST['contrasena'], PASSWORD_DEFAULT) : null;
    $activo = $_POST['activo'] ? 1 : 0;
    $ruta_avatar = $_POST['ruta_avatar'] ?: NULL;

    $sql = "UPDATE usuario SET 
            email='$email',
            activo=$activo,
            ruta_avatar=" . ($ruta_avatar ? "'$ruta_avatar'" : "NULL") . 
            ($contrasena ? ", contrasena='$contrasena'" : "") . "
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

$result = $conn->query("SELECT * FROM usuario WHERE id=$id");
$usuario = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Usuario</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Editar Usuario</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= $usuario['email'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña (dejar vacío para no cambiar)</label>
            <input type="password" name="contrasena" class="form-control">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="activo" class="form-check-input" <?= $usuario['activo'] ? 'checked' : '' ?>>
            <label class="form-check-label">Activo</label>
        </div>
        <div class="mb-3">
            <label class="form-label">Ruta Avatar (opcional)</label>
            <input type="text" name="ruta_avatar" class="form-control" value="<?= $usuario['ruta_avatar'] ?>">
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
