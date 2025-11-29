<?php
session_start();
include("conexion.php");

$error_user = "";
$error_admin = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tipo = $_POST['tipo_login'] ?? '';

    // Campos comunes:
    $email = trim($_POST['email'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    if ($email === '' || $contrasena === '') {
        if ($tipo === 'user') {
            $error_user = "Completa todos los campos.";
        } else {
            $error_admin = "Completa todos los campos.";
        }
    } else {
        $stmt = $conn->prepare("SELECT id, email, contrasena, rol FROM usuario WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 0) {
            if ($tipo === 'user') $error_user = "Usuario no encontrado.";
            else $error_admin = "Usuario no encontrado.";
        } else {
            $user = $res->fetch_assoc();

            if ($user['contrasena'] !== $contrasena) {
                if ($tipo === 'user') $error_user = "Contraseña incorrecta.";
                else $error_admin = "Contraseña incorrecta.";
            } 
            else {
                // Validación de rol según formulario presionado
                if ($tipo === "user" && $user['rol'] !== "user") {
                    $error_user = "No tienes rol de usuario.";
                } 
                else if ($tipo === "admin" && $user['rol'] !== "admin") {
                    $error_admin = "No tienes permisos de administrador.";
                }
                else {
                    // Login correcto
                    $_SESSION['usuario_id'] = $user['id'];
                    $_SESSION['usuario_email'] = $user['email'];
                    $_SESSION['usuario_rol'] = $user['rol'];

                    if ($tipo === "admin") {
                        header("Location: admin.php");
                    } else if ($tipo === "admin" || $tipo === "user") {
                        header("Location: inicio_usuarios.php");
                    } else {
                        header("Location: login.php");
                    }
                    exit;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Iniciar sesión</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">

    <!-- LOGIN USUARIO -->
    <div class="col-md-5 mb-4">
      <div class="card shadow">
        <div class="card-body">
          <h4 class="text-center mb-3">Login Usuario</h4>

          <?php if ($error_user): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error_user) ?></div>
          <?php endif; ?>

          <form method="POST">
            <input type="hidden" name="tipo_login" value="user">

            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
              <label>Contraseña</label>
              <input type="password" name="contrasena" class="form-control">
            </div>

            <button class="btn btn-primary w-100">Ingresar como Usuario</button>
          </form>
        </div>
      </div>
    </div>

    <!-- LOGIN ADMIN -->
    <div class="col-md-5">
      <div class="card shadow">
        <div class="card-body">
          <h4 class="text-center mb-3">Login Administrador</h4>

          <?php if ($error_admin): ?>
            <div class="alert alert-warning"><?= htmlspecialchars($error_admin) ?></div>
          <?php endif; ?>

          <form method="POST">
            <input type="hidden" name="tipo_login" value="admin">

            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
              <label>Contraseña</label>
              <input type="password" name="contrasena" class="form-control">
            </div>

            <button class="btn btn-dark w-100">Ingresar como Admin</button>
          </form>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>
