<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
session_start();
include 'conexion.php';

echo '<!DOCTYPE html><head><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script></head><body>';

if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Empleador') {
    die("<script>Swal.fire('Acceso Denegado', 'No tienes permisos.', 'error').then(()=>{window.location='login.html'});</script>");
}

try {
    $nombre_usuario = $_SESSION['usuario'];
    $sql_id = "SELECT e.id_empleador FROM empleador e JOIN usuario u ON e.id_usuario = u.id_usuario WHERE u.nombre =?";
    $stmt = $conn->prepare($sql_id);
    $stmt->bind_param("s", $nombre_usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $id_empleador = $row['id_empleador'];
    } else {
        throw new Exception("No se encontró tu perfil de empresa.");
    }

    $titulo = $_POST['titulo'];
    $salario =!empty($_POST['salario'])? $_POST['salario'] : 0;
    $ubicacion = $_POST['ubicacion'];
    $desc = $_POST['descripcion'];
    $req = $_POST['requisitos'];

    $sql_insert = "INSERT INTO vacante (id_empleador, titulo_puesto, salario, ubicacion, descripcion, requisitos) VALUES (?,?,?,?,?,?)";
    $stmt2 = $conn->prepare($sql_insert);
    $stmt2->bind_param("isssss", $id_empleador, $titulo, $salario, $ubicacion, $desc, $req);
    $stmt2->execute();

    echo "<script>
        Swal.fire({
            title: '¡Publicada!',
            text: 'La vacante está ahora visible para los candidatos.',
            icon: 'success',
            confirmButtonColor: '#0056b3'
        }).then(() => {
            window.location.href = 'panel.php';
        });
    </script>";

} catch (Exception $e) {
    echo "<script>Swal.fire('Error', '".addslashes($e->getMessage())."', 'error').then(()=>{window.history.back()});</script>";
}
echo '</body></html>';
?>