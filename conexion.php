<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$nombre_base = "chimalaboradb";

try {
    $conn = new mysqli($servidor, $usuario, $password);
} catch (mysqli_sql_exception $e) {
    die("<h3>Error Crítico</h3><p>No se pudo conectar a XAMPP.</p>");
}

if ($conn->connect_error) {
    die("Conexión fallida: ". $conn->connect_error);
}

// Crear base de datos si no existe (Seguro)
$sql_crear = "CREATE DATABASE IF NOT EXISTS $nombre_base CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn->query($sql_crear) === TRUE) {
    $conn->select_db($nombre_base);
} else {
    die("Error al intentar crear la base de datos: ". $conn->error);
}

$conn->set_charset("utf8mb4");
?>