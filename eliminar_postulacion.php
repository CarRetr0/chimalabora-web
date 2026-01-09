<?php
session_start();
include 'conexion.php';

echo '<!DOCTYPE html><head><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script></head><body>';

if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Candidato' ||!isset($_GET['id'])) {
    die("<script>window.location='panel.php';</script>");
}

$id_solicitud = $_GET['id'];
$nombre_usuario = $_SESSION['usuario'];

$sql_user = "SELECT id_candidato FROM candidato c JOIN usuario u ON c.id_usuario = u.id_usuario WHERE u.nombre =?";
$stmt = $conn->prepare($sql_user);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
    $id_candidato = $row['id_candidato'];

    $sql_del = "DELETE FROM solicitud WHERE id_solicitud =? AND id_candidato =?";
    $stmt_del = $conn->prepare($sql_del);
    $stmt_del->bind_param("ii", $id_solicitud, $id_candidato);
    
    if ($stmt_del->execute()) {
        echo "<script>
            Swal.fire({
                title: 'Cancelada',
                text: 'Tu postulación ha sido retirada.',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.href = 'mis_postulaciones.php';
            });
        </script>";
    }
}
echo '</body></html>';
?>