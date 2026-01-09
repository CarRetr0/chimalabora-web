<?php
include 'conexion.php';

$sql1 = "SHOW COLUMNS FROM candidato LIKE 'descripcion_perfil'";
$result = $conn->query($sql1);
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE candidato ADD COLUMN descripcion_perfil TEXT NULL AFTER nivel_estudio");
    echo "Campo 'descripcion_perfil' agregado.<br>";
}

$sql2 = "SHOW COLUMNS FROM candidato LIKE 'titulo_profesional'";
$result = $conn->query($sql2);
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE candidato ADD COLUMN titulo_profesional VARCHAR(100) NULL AFTER nivel_estudio");
    echo "Campo 'titulo_profesional' agregado.<br>";
}

echo "<h3>Base de datos actualizada correctamente.</h3>";
?>