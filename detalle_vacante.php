<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Candidato' ||!isset($_GET['id'])) {
    header("Location: panel.php");
    exit;
}

$id_vacante = $_GET['id'];

$sql = "SELECT v.*, e.nombre_empresa, e.direccion_empresa 
        FROM vacante v 
        JOIN empleador e ON v.id_empleador = e.id_empleador 
        WHERE v.id_vacante =?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_vacante);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Vacante no encontrada";
    exit;
}

$vacante = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($vacante['titulo_puesto']);?></title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="auth-wrapper" style="align-items: flex-start; padding-top: 2rem;">
        <div class="auth-card" style="max-width: 800px; text-align: left;">
            <a href="ver_vacantes.php" class="btn btn-outline" style="width: auto; margin-bottom: 2rem;">← Volver al listado</a>

            <header style="border-bottom: 1px solid #eee; padding-bottom: 1.5rem; margin-bottom: 1.5rem;">
                <h1 style="color: var(--color-primary); margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($vacante['titulo_puesto']);?>
                </h1>
                <h3 style="color: #666;">
                    <?php echo htmlspecialchars($vacante['nombre_empresa']);?>
                </h3>
                <div style="margin-top: 1rem; font-size: 1.1rem;">
                    <span style="margin-right: 1.5rem;"><strong>$<?php echo number_format($vacante['salario']);?> MXN</strong> / Mes</span>
                    <span><?php echo htmlspecialchars($vacante['ubicacion']);?></span>
                </div>
            </header>

            <section style="margin-bottom: 2rem;">
                <h3 style="color: var(--color-primary-dark); margin-bottom: 0.5rem;">Descripción del Puesto</h3>
                <p style="white-space: pre-line; line-height: 1.8;">
                    <?php echo htmlspecialchars($vacante['descripcion']);?>
                </p>
            </section>

            <section style="margin-bottom: 2rem;">
                <h3 style="color: var(--color-primary-dark); margin-bottom: 0.5rem;">Requisitos</h3>
                <p style="white-space: pre-line; line-height: 1.8;">
                    <?php echo htmlspecialchars($vacante['requisitos']);?>
                </p>
            </section>

            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; text-align: center; margin-top: 3rem;">
                <p style="margin-bottom: 1rem;">¿Te interesa este empleo? Envía tu postulación ahora.</p>
                <a href="postular.php?id=<?php echo $vacante['id_vacante'];?>" 
                   class="btn btn-primary" 
                   style="width: 100%; max-width: 300px; font-size: 1.2rem; padding: 1rem;">
                   Postularme Ahora
                </a>
            </div>
        </div>
    </div>
</body>
</html>