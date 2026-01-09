<?php
include 'conexion.php';

// Crear tabla VACANTE si no existe
$sql = "CREATE TABLE IF NOT EXISTS vacante (
    id_vacante INT AUTO_INCREMENT PRIMARY KEY,
    id_empleador INT NOT NULL,
    titulo_puesto VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    requisitos TEXT NOT NULL,
    salario DECIMAL(10,2) DEFAULT NULL,
    ubicacion VARCHAR(200) NOT NULL,
    fecha_publicacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    estatus ENUM('Activa', 'Cerrada') DEFAULT 'Activa',
    FOREIGN KEY (id_empleador) REFERENCES empleador(id_empleador) ON DELETE CASCADE
) ENGINE=InnoDB;";

if ($conn->query($sql) === TRUE) {
    echo "Tabla 'vacante' creada o verificada correctamente.";
} else {
    echo "Error: ". $conn->error;
}
?>