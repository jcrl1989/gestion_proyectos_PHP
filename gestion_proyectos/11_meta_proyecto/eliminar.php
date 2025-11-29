<?php
include("../conexion.php");

$id_meta = $_GET['id_meta'] ?? null;
$id_proyecto = $_GET['id_proyecto'] ?? null;

if ($id_meta && $id_proyecto) {
    $sql = "DELETE FROM meta_proyecto WHERE id_meta = $id_meta AND id_proyecto = $id_proyecto";
    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al eliminar: " . $conn->error;
    }
} else {
    header("Location: listar.php");
}
?>
