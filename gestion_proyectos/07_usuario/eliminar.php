<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;

if ($id) {
    $sql = "DELETE FROM usuario WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: listar.php");
}
?>
