<?php
include("../conexion.php");
$id_proyecto = $_GET['id_proyecto'] ?? null;

if ($id_proyecto) {
    $sql = "DELETE FROM estado_proyecto WHERE id_proyecto = $id_proyecto";
    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al eliminar: " . $conn->error;
    }
} else {
    header("Location: listar.php");
}
?>
