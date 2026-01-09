<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Empleador') {
    header("Location: panel.php");
    exit;
}

$nombre_usuario = $_SESSION['usuario'];

$sql = "SELECT s.id_solicitud, s.fecha_postulacion, v.titulo_puesto, 
               u_cand.nombre, u_cand.apellido_paterno
        FROM solicitud s
        JOIN vacante v ON s.id_vacante = v.id_vacante
        JOIN empleador e ON v.id_empleador = e.id_empleador
        JOIN usuario u_emp ON e.id_usuario = u_emp.id_usuario
        JOIN candidato c ON s.id_candidato = c.id_candidato
        JOIN usuario u_cand ON c.id_usuario = u_cand.id_usuario
        WHERE u_emp.nombre =? 
        ORDER BY s.fecha_postulacion DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <title>Candidatos Recibidos</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="auth-wrapper" style="align-items: flex-start; padding-top: 2rem;">
        <div class="auth-card" style="max-width: 1000px; text-align: left;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
                <h2 class="brand-title">Postulantes Recibidos</h2>
                <a href="panel.php" class="btn btn-outline" style="width:auto; margin:0;">Volver</a>
            </div>

            <?php if ($resultado->num_rows > 0):?>
                <div style="display:grid; gap:1rem;">
                <?php while($row = $resultado->fetch_assoc()):?>
                    <div style="border:1px solid #ddd; padding:1.5rem; border-radius:8px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <h3 style="color:var(--color-primary); margin-bottom:0.5rem;">
                                <?php echo htmlspecialchars($row['nombre']. ' '. $row['apellido_paterno']);?>
                            </h3>
                            <p style="margin-bottom:0.2rem;"><strong>Aplicó a:</strong> <?php echo htmlspecialchars($row['titulo_puesto']);?></p>
                            <small style="color:#666;">Fecha: <?php echo date('d/m/Y', strtotime($row['fecha_postulacion']));?></small>
                        </div>
                        <div style="text-align:right;">
                            <a href="detalle_candidato.php?id=<?php echo $row['id_solicitud'];?>" 
                               class="btn btn-primary" 
                               style="padding:0.5rem 1rem; width:auto;">
                                Ver Perfil Completo
                            </a>
                        </div>
                    </div>
                <?php endwhile;?>
                </div>
            <?php else:?>
                <p style="text-align:center; padding:2rem;">Aún no has recibido postulaciones.</p>
            <?php endif;?>
        </div>
    </div>
</body>
</html>