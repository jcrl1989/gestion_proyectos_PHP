<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.php");
  exit;
}

if ($_SESSION['usuario_rol'] !== 'admin') {
  header("Location: inicio_usuarios.php");
  exit;
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administración - Sistema de Proyectos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container text-center mt-5">
  <h1 class="mb-4">Panel de Administración</h1>
  <p class="lead text-muted mb-5">Opciones administrativas</p>

  <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
    <a href="08_estado/listar.php" class="btn btn-primary btn-lg">Estado</a>
    <a href="09_estado_proyecto/listar.php" class="btn btn-success btn-lg"> Estado Proyecto</a>
    <a href="10_meta_estrategica/listar.php" class="btn btn-warning btn-lg">Meta Estratégica</a>
    <a href="11_meta_proyecto/listar.php" class="btn btn-info btn-lg">Meta Proyecto</a>
    <a href="12_objetivo_estrategico/listar.php" class="btn btn-secondary btn-lg">Objetivo Estratégico</a>
    <a href="13_tipo_producto/listar.php" class="btn btn-danger btn-lg">13 Tipo Producto</a>
    <a href="14_tipo_proyecto/listar.php" class="btn btn-dark btn-lg text-white">14 Tipo Proyecto</a>
    <a href="15_tipo_responsable/listar.php" class="btn btn-light btn-lg border">15 Tipo Responsable</a>
    <a href="16_variable_estrategica/listar.php" class="btn btn-info btn-lg">17 Variable Estratégica</a>
  </div>

  <a href="logout.php" class="btn btn-outline-danger btn-lg">Salir de Administración</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
