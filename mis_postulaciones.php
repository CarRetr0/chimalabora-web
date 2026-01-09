<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Candidato') {
    header("Location: login.html");
    exit;
}

$nombre_usuario = $_SESSION['usuario'];

$sql = "SELECT s.id_solicitud, s.fecha_postulacion, s.estatus, v.titulo_puesto, e.nombre_empresa 
        FROM solicitud s
        JOIN vacante v ON s.id_vacante = v.id_vacante
        JOIN empleador e ON v.id_empleador = e.id_empleador
        JOIN candidato c ON s.id_candidato = c.id_candidato
        JOIN usuario u ON c.id_usuario = u.id_usuario
        WHERE u.nombre =?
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
    <title>Mis Postulaciones</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="auth-wrapper" style="align-items: flex-start; padding-top: 2rem;">
        <div class="auth-card" style="max-width: 900px; text-align: left;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
                <h2 class="brand-title">Mis Postulaciones</h2>
                <a href="panel.php" class="btn btn-outline" style="width:auto; margin:0;">Volver</a>
            </div>

            <?php if ($resultado->num_rows > 0):?>
                <table style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f4f4f4; text-align:left;">
                            <th style="padding:10px;">Puesto</th>
                            <th style="padding:10px;">Empresa</th>
                            <th style="padding:10px;">Fecha</th>
                            <th style="padding:10px;">Estatus</th>
                            <th style="padding:10px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $resultado->fetch_assoc()):?>
                            <tr style="border-bottom:1px solid #ddd;">
                                <td style="padding:10px; font-weight:bold; color:var(--color-primary);">
                                    <?php echo htmlspecialchars($row['titulo_puesto']);?>
                                </td>
                                <td style="padding:10px;"><?php echo htmlspecialchars($row['nombre_empresa']);?></td>
                                <td style="padding:10px;"><?php echo date('d/m/Y', strtotime($row['fecha_postulacion']));?></td>
                                <td style="padding:10px;">
                                    <?php echo $row['estatus'];?>
                                </td>
                                <td style="padding:10px;">
                                    <button class="btn btn-danger" 
                                            style="padding:5px 10px; font-size:0.8rem; width:auto;"
                                            onclick="confirmarCancelar(<?php echo $row['id_solicitud'];?>)">
                                       Cancelar
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile;?>
                    </tbody>
                </table>
            <?php else:?>
                <p style="text-align:center; padding:2rem;">Aún no te has postulado a ninguna vacante.</p>
                <div style="text-align:center;">
                    <a href="ver_vacantes.php" class="btn btn-primary" style="width:auto;">Ir a buscar empleo</a>
                </div>
            <?php endif;?>
        </div>
    </div>

    <script>
        function confirmarCancelar(id) {
            Swal.fire({
                title: '¿Cancelar postulación?',
                text: "Si la empresa ya te vio, esto podría verse mal.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, retirar mi CV',
                cancelButtonText: 'No, conservar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'eliminar_postulacion.php?id=' + id;
                }
            })
        }
    </script>
</body>
</html>