<?php
require_once __DIR__ . '/../conexion.php';

$id = $_GET['id'] ?? null;
if ($id) {
  $conn->query("DELETE FROM producto_entregable WHERE id_producto=$id");
  $conn->query("DELETE FROM producto WHERE id=$id");
}
header("Location: listar.php");
?>
