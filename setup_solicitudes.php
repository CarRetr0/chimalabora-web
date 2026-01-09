<?php
include 'conexion.php';


$sql = "CREATE TABLE IF NOT EXISTS solicitud (
    id_solicitud INT AUTO_INCREMENT PRIMARY KEY,
    id_candidato INT NOT NULL,
    id_vacante INT NOT NULL,
    fecha_postulacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    estatus ENUM('Pendiente', 'Visto', 'En Proceso', 'Rechazada', 'Contratado') DEFAULT 'Pendiente',
    
    -- Esta llave 'UNIQUE' evita que alguien se postule 2 veces a lo mismo
    UNIQUE KEY unique_postulacion (id_candidato, id_vacante),
    
    FOREIGN KEY (id_candidato) REFERENCES candidato(id_candidato) ON DELETE CASCADE,
    FOREIGN KEY (id_vacante) REFERENCES vacante(id_vacante) ON DELETE CASCADE
) ENGINE=InnoDB;";

if ($conn->query($sql) === TRUE) {
    echo "✅ Tabla 'solicitud' creada correctamente. ¡Listo para programar!";
} else {
    echo "❌ Error creando tabla: ". $conn->error;
}
?>