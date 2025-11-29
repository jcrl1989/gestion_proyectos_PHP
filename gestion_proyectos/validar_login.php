<?php
session_start();
include("conexion.php");

$email = $_POST['email'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuario WHERE email = '$email' LIMIT 1";
$res = $conn->query($sql);

if ($res->num_rows == 0) {
  header("Location: login.php?error=Usuario no encontrado");
  exit;
}

$usr = $res->fetch_assoc();

// Validar contraseña 
if ($usr['contrasena'] !== $contrasena) {
  header("Location: login.php?error=Contraseña incorrecta");
  exit;
}

// Guardar sesión
$_SESSION['usuario_id'] = $usr['id'];
$_SESSION['usuario_email'] = $usr['email'];
$_SESSION['usuario_rol'] = $usr['rol'];

// Redirigir según rol
if ($usr['rol'] == 'admin') {
  header("Location: admin.php");
} else {
  header("Location: inicio_usuarios.php");
}
exit;
