<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;

if ($id) {
    $sql = "DELETE FROM tipo_responsable WHERE id = $id";
    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al eliminar: " . $conn->error;
    }
} else {
    header("Location: listar.php");
}
?>
