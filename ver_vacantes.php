<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Candidato') {
    header("Location: panel.php");
    exit;
}

$sql = "SELECT v.*, e.nombre_empresa 
        FROM vacante v 
        JOIN empleador e ON v.id_empleador = e.id_empleador 
        WHERE v.estatus = 'Activa' 
        ORDER BY v.fecha_publicacion DESC";

$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bolsa de Trabajo</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
      .vacante-card { background: white; border: 1px solid var(--color-border); border-radius: var(--radius-standard); padding: 1.5rem; margin-bottom: 1.5rem; transition: transform 0.2s; }
      .vacante-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-card); border-color: var(--color-primary); }
      .vacante-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; }
      .empresa-tag { background-color: var(--color-secondary); color: var(--color-primary-dark); padding: 0.3rem 0.8rem; border-radius: 4px; font-size: 0.85rem; font-weight: bold; }
      .vacante-desc { margin-bottom: 1.5rem; color: #555; }
      .no-vacantes { text-align: center; padding: 3rem; background: white; border-radius: var(--radius-standard); }
    </style>
</head>
<body>
    <div class="auth-wrapper" style="align-items: flex-start; padding-top: 2rem;">
        <div class="auth-card" style="max-width: 900px; text-align: left;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div>
                    <h2 class="brand-title" style="font-size: 1.8rem;">Oportunidades Recientes</h2>
                    <p class="brand-subtitle">Empleos cerca de ti en Chimalhuacán</p>
                </div>
                <a href="panel.php" class="btn btn-outline" style="width: auto; margin:0;">Volver al Panel</a>
            </div>

            <?php if ($resultado->num_rows > 0):?>
                <?php while($vacante = $resultado->fetch_assoc()):?>
                    <article class="vacante-card">
                        <div class="vacante-header">
                            <div>
                                <h3 style="color: var(--color-primary); font-size: 1.3rem;">
                                    <?php echo htmlspecialchars($vacante['titulo_puesto']);?>
                                </h3>
                                <span class="empresa-tag"><?php echo htmlspecialchars($vacante['nombre_empresa']);?></span>
                            </div>
                            <div style="text-align: right;">
                                <span style="display:block; font-weight:bold; color: var(--color-success); font-size: 1.1rem;">
                                    $<?php echo number_format($vacante['salario']);?> MXN
                                </span>
                                <small style="color: #999;">Publicado: <?php echo date('d/m/Y', strtotime($vacante['fecha_publicacion']));?></small>
                            </div>
                        </div>

                        <p><?php echo htmlspecialchars($vacante['ubicacion']);?></p>

                        <p class="vacante-desc">
                            <?php echo substr(htmlspecialchars($vacante['descripcion']), 0, 200). '...';?>
                        </p>

                        <button class="btn btn-primary" style="width: auto; padding: 0.5rem 1.5rem;" 
                                onclick="window.location.href='detalle_vacante.php?id=<?php echo $vacante['id_vacante'];?>'">
                            Ver Detalles Completos
                        </button>
                    </article>
                <?php endwhile;?>
            <?php else:?>
                <div class="no-vacantes">
                    <h3>No hay vacantes activas</h3>
                    <p>Las empresas locales publicarán nuevas ofertas pronto.</p>
                </div>
            <?php endif;?>
        </div>
    </div>
</body>
</html>