<?php
session_start();
include 'conexion.php';

echo '<!DOCTYPE html><head><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script></head><body>';

if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Empleador' ||!isset($_GET['id'])) {
    die("<script>window.location='panel.php';</script>");
}

$id_vacante = $_GET['id'];
$nombre_usuario = $_SESSION['usuario'];

$sql_check = "SELECT v.id_vacante FROM vacante v JOIN empleador e ON v.id_empleador = e.id_empleador JOIN usuario u ON e.id_usuario = u.id_usuario WHERE v.id_vacante =? AND u.nombre =?";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param("is", $id_vacante, $nombre_usuario);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    $sql_del = "DELETE FROM vacante WHERE id_vacante =?";
    $stmt_del = $conn->prepare($sql_del);
    $stmt_del->bind_param("i", $id_vacante);
    
    if ($stmt_del->execute()) {
        echo "<script>
            Swal.fire({
                title: 'Eliminada',
                text: 'La vacante ha sido eliminada correctamente.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                window.location.href = 'mis_vacantes.php';
            });
        </script>";
    }
} else {
    echo "<script>Swal.fire('Error', 'No tienes permiso.', 'error').then(()=>{window.location='mis_vacantes.php'});</script>";
}
echo '</body></html>';
?>