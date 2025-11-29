<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inicio Usuario - Sistema de Gestión</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4 text-center">
  <h1>Bienvenido, <?= htmlspecialchars($_SESSION['usuario_email'] ?? 'Usuario') ?></h1>
  

  <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
    <a href="00_actividad/listar.php" class="btn btn-primary">Actividad</a>
    <a href="01_archivo/listar.php" class="btn btn-success">Archivo</a>
    <a href="02_entregable/listar.php" class="btn btn-warning">Entregable</a>
    <a href="03_presupuesto/listar.php" class="btn btn-info">Presupuesto</a>
    <a href="04_producto/listar.php" class="btn btn-secondary">Producto</a>
    <a href="05_proyecto/listar.php" class="btn btn-danger">Proyecto</a>
    <a href="06_responsable/listar.php" class="btn btn-dark text-white">Responsable</a>
    <a href="07_usuario/listar.php" class="btn btn-light border">Usuario</a>
  </div>

  <div class="mt-4">

    <a href="logout.php" class="btn btn-outline-danger ms-2">Cerrar sesión</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
