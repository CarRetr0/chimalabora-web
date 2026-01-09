<?php
session_start();
include 'conexion.php';

echo '<!DOCTYPE html><head><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script></head><body>';

if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Candidato') {
    header("Location: panel.php");
    exit;
}

$nombre_usuario = $_SESSION['usuario'];
$telefono = $_POST['telefono'];
$titulo = $_POST['titulo_profesional'];
$nivel = $_POST['nivel_estudio'];
$desc = $_POST['descripcion_perfil'];

$conn->begin_transaction();

try {
    $sql_u = "UPDATE usuario SET telefono =? WHERE nombre =?";
    $stmt1 = $conn->prepare($sql_u);
    $stmt1->bind_param("ss", $telefono, $nombre_usuario);
    $stmt1->execute();

    $sql_id = "SELECT id_usuario FROM usuario WHERE nombre =?";
    $stmt_id = $conn->prepare($sql_id);
    $stmt_id->bind_param("s", $nombre_usuario);
    $stmt_id->execute();
    $res = $stmt_id->get_result();
    $fila = $res->fetch_assoc();
    $id_usuario = $fila['id_usuario'];

    $sql_c = "UPDATE candidato SET titulo_profesional =?, nivel_estudio =?, descripcion_perfil =? WHERE id_usuario =?";
    $stmt2 = $conn->prepare($sql_c);
    $stmt2->bind_param("sssi", $titulo, $nivel, $desc, $id_usuario);
    $stmt2->execute();

    $conn->commit();
    echo "<script>
        Swal.fire({
            title: 'Perfil Actualizado',
            text: 'Tu información profesional se ha guardado correctamente.',
            icon: 'success',
            confirmButtonColor: '#0056b3'
        }).then(() => {
            window.location.href = 'panel.php';
        });
    </script>";

} catch (Exception $e) {
    $conn->rollback();
    echo "<script>Swal.fire('Error', '".addslashes($e->getMessage())."', 'error');</script>";
}
echo '</body></html>';
?>