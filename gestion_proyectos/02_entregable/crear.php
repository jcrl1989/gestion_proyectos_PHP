<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $codigo = $_POST['codigo'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin_prevista = $_POST['fecha_fin_prevista'];
    $fecha_fin = $_POST['fecha_finalizacion'];

    // Insertar entregable
    $sql = "INSERT INTO entregable (titulo, descripcion, codigo, fecha_inicio, fecha_fin_prevista, fecha_finalizacion)
            VALUES ('$titulo', '$descripcion', '$codigo', '$fecha_inicio', '$fecha_fin_prevista', '$fecha_fin')";

    if ($conn->query($sql)) {
        $id_entregable = $conn->insert_id;

        // Guardar productos asociados
        if (!empty($_POST['productos'])) {
            foreach ($_POST['productos'] as $id_producto) {
                $conn->query("INSERT INTO producto_entregable (id_producto, id_entregable) VALUES ($id_producto, $id_entregable)");
            }
        }

        // Guardar responsables asociados
        if (!empty($_POST['responsables'])) {
            foreach ($_POST['responsables'] as $id_responsable) {
                $conn->query("INSERT INTO responsable_entregable (id_responsable, id_entregable) VALUES ($id_responsable, $id_entregable)");
            }
        }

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
<title>Nuevo Entregable</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2>Nuevo Entregable</h2>
<form method="POST" class="mt-3">
    <div class="mb-3">
        <label class="form-label">Código</label>
        <input type="text" name="codigo" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <input type="text" name="descripcion" class="form-control" required>
