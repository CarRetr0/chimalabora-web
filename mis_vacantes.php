<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Empleador') {
    header("Location: panel.php");
    exit;
}

$nombre_usuario = $_SESSION['usuario'];
$sql_id = "SELECT id_empleador FROM empleador e JOIN usuario u ON e.id_usuario = u.id_usuario WHERE u.nombre =?";
$stmt = $conn->prepare($sql_id);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$res_id = $stmt->get_result();
$row_id = $res_id->fetch_assoc();
$id_empleador = $row_id['id_empleador'];

$sql = "SELECT * FROM vacante WHERE id_empleador =? ORDER BY fecha_publicacion DESC";
$stmt2 = $conn->prepare($sql);
$stmt2->bind_param("i", $id_empleador);
$stmt2->execute();
$resultado = $stmt2->get_result();
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <title>Mis Vacantes | ChimaLabora</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="auth-wrapper" style="align-items: flex-start; padding-top: 2rem;">
        <div class="auth-card" style="max-width: 900px; text-align: left;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2 class="brand-title">Gestionar mis Vacantes</h2>
                <a href="panel.php" class="btn btn-outline" style="width: auto; margin:0;">Volver al Panel</a>
            </div>

            <?php if ($resultado->num_rows > 0):?>
                <table style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f4f4f4; text-align:left;">
                            <th style="padding:10px;">Puesto</th>
                            <th style="padding:10px;">Fecha</th>
                            <th style="padding:10px;">Salario</th>
                            <th style="padding:10px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $resultado->fetch_assoc()):?>
                            <tr style="border-bottom:1px solid #ddd;">
                                <td style="padding:10px; font-weight:bold; color:var(--color-primary);">
                                    <?php echo htmlspecialchars($row['titulo_puesto']);?>
                                </td>
                                <td style="padding:10px;"><?php echo date('d/m/Y', strtotime($row['fecha_publicacion']));?></td>
                                <td style="padding:10px;">$<?php echo number_format($row['salario']);?></td>
                                <td style="padding:10px;">
                                    <button class="btn btn-danger" 
                                            style="padding:5px 10px; font-size:0.8rem; width:auto;"
                                            onclick="confirmarBorrado(<?php echo $row['id_vacante'];?>)">
                                       Eliminar
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile;?>
                    </tbody>
                </table>
            <?php else:?>
                <p style="text-align:center; padding:2rem;">No tienes vacantes activas.</p>
                <div style="text-align:center;">
                    <a href="publicar_vacante.php" class="btn btn-primary" style="width:auto;">Publicar Nueva</a>
                </div>
            <?php endif;?>
        </div>
    </div>

    <script>
        function confirmarBorrado(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción eliminará la vacante permanentemente.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'eliminar_vacante.php?id=' + id;
                }
            })
        }
    </script>
</body>
</html>