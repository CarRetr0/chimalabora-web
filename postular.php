<?php
session_start();
include 'conexion.php';

echo '<!DOCTYPE html><head><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script></head><body>';

if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Candidato') {
    die("<script>Swal.fire('Atención', 'Debes iniciar sesión como Candidato.', 'warning').then(()=>{window.location='login.html'});</script>");
}

if (!isset($_GET['id'])) {
    die("<script>window.location='panel.php';</script>");
}
$id_vacante = $_GET['id'];
$nombre_usuario = $_SESSION['usuario'];

try {
    $sql_c = "SELECT c.id_candidato FROM candidato c JOIN usuario u ON c.id_usuario = u.id_usuario WHERE u.nombre =?";
    $stmt = $conn->prepare($sql_c);
    $stmt->bind_param("s", $nombre_usuario);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($fila = $res->fetch_assoc()) {
        $id_candidato = $fila['id_candidato'];
    } else {
        throw new Exception("Perfil no encontrado");
    }

    $sql_ins = "INSERT INTO solicitud (id_candidato, id_vacante) VALUES (?,?)";
    $stmt2 = $conn->prepare($sql_ins);
    $stmt2->bind_param("ii", $id_candidato, $id_vacante);
    
    if ($stmt2->execute()) {
        echo "<script>
            Swal.fire({
                title: '¡Postulación Enviada!',
                text: 'La empresa ha recibido tu interés. ¡Mucha suerte!',
                icon: 'success',
                confirmButtonColor: '#28a745'
            }).then(() => {
                window.location.href = 'mis_postulaciones.php';
            });
        </script>";
    }

} catch (Exception $e) {
    if ($conn->errno == 1062) {
        echo "<script>
            Swal.fire({
                title: 'Ya te has postulado',
                text: 'No es necesario enviar la solicitud dos veces.',
                icon: 'info',
                confirmButtonColor: '#0056b3'
            }).then(() => {
                window.location.href = 'ver_vacantes.php';
            });
        </script>";
    } else {
        echo "<script>Swal.fire('Error', '".addslashes($e->getMessage())."', 'error');</script>";
    }
}
echo '</body></html>';
?>