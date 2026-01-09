<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    echo '<script>alert("Acceso Denegado"); window.location.href="login.html";</script>';
    session_destroy();
    exit;
}

$nombre = $_SESSION['usuario'];
$rol = $_SESSION['rol'];
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
     .dashboard-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid var(--color-border); }
     .welcome-text span { color: var(--color-primary); font-weight: bold; }
     .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
     .card { background: white; padding: 1.5rem; border-radius: var(--radius-standard); box-shadow: var(--shadow-card); border-top: 4px solid var(--color-primary); }
     .card h3 { margin-bottom: 1rem; color: var(--color-primary-dark); }
     .btn-danger { background-color: var(--color-error); color: white; width: auto; display: inline-block; }
     .badge { padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.85rem; font-weight: bold; background-color: var(--color-secondary); color: var(--color-primary); }
    </style>
</head>
<body>
    <div class="auth-wrapper" style="align-items: flex-start; padding-top: 3rem;">
        <div class="auth-card" style="max-width: 1000px; text-align: left;">
            <div class="dashboard-header">
                <div class="welcome-text">
                    <h2>Hola, <span><?php echo htmlspecialchars($nombre);?></span></h2>
                    <p>Tu rol actual: <span class="badge"><?php echo $rol;?></span></p>
                </div>
                <a href="logout.php" class="btn btn-danger" style="padding: 0.5rem 1.5rem;">Cerrar Sesión</a>
            </div>

            <?php if ($rol == 'Candidato'):?>
                <div class="dashboard-grid">
                    <div class="card">
                        <h3>Buscar Empleo</h3>
                        <p>Explora las vacantes disponibles en Chimalhuacán.</p>
                        <a href="ver_vacantes.php" class="btn btn-primary" style="margin-top: 1rem;">Ver Vacantes</a>
                    </div>
                    <div class="card">
                        <h3>Mis Postulaciones</h3>
                        <p>Revisa el estado de tus solicitudes enviadas.</p>
                        <a href="mis_postulaciones.php" class="btn btn-outline">Ver Historial</a>
                    </div>
                    <div class="card">
                        <h3>Mi CV</h3>
                        <p>Actualiza tu información profesional.</p>
                        <a href="mi_cv.php" class="btn btn-outline">Editar Perfil</a>
                    </div>
                </div>
            <?php elseif ($rol == 'Empleador'):?>
                <div class="dashboard-grid">
                    <div class="card">
                        <h3>Publicar Vacante</h3>
                        <p>Crea una nueva oferta laboral para encontrar talento local.</p>
                        <a href="publicar_vacante.php" class="btn btn-primary" style="margin-top: 1rem;">Crear Oferta</a>
                    </div>
                    <div class="card">
                        <h3>Gestión de Vacantes</h3>
                        <p>Administra y elimina tus vacantes activas.</p>
                        <a href="mis_vacantes.php" class="btn btn-outline">Ver Mis Vacantes</a>
                    </div>
                    <div class="card">
                        <h3>Candidatos</h3>
                        <p>Gestiona las solicitudes recibidas.</p>
                        <a href="ver_candidatos.php" class="btn btn-outline">Ver Postulantes</a>
                    </div>
                </div>
            <?php else:?>
                <p>Error: Rol de usuario no reconocido.</p>
            <?php endif;?>
        </div>
    </div>
</body>
</html>