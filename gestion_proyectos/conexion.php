<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "127.0.0.1";
$username = "root";
$password = ""; 
$dbname = "universidad_gestion_proyectos";
$port = 3308; 

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_errno) {
    die("Error de conexión (" . $conn->connect_errno . "): " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
