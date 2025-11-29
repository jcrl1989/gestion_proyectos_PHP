<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;

if ($id) {
    $conn->query("DELETE FROM producto_entregable WHERE id_entregable=$id");
    $conn->query("DELETE FROM responsable_entregable WHERE id_entregable=$id");
    $sql = "DELETE FROM entregable WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al eliminar: " . $conn->error;
    }
} else {
    header("Location: listar.php");
}
?>
