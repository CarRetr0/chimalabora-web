<?php
// guardar_registro.php
include 'conexion.php';

// Cargar SweetAlert
echo '<!DOCTYPE html><head><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script></head><body>';

$nombre = trim($_POST['nombre']);
$apellidos = trim($_POST['apellidos']);
$email = trim($_POST['email']);
$pass = trim($_POST['password']); 
$telefono = trim($_POST['telefono']);
$rol = isset($_POST['rol'])? $_POST['rol'] : 'Candidato'; 

$conn->begin_transaction();

try {
    // Insertar Usuario
    $sql_user = "INSERT INTO usuario (nombre, apellido_paterno, apellido_materno, correo, contrasena, telefono, tipo_usuario) VALUES (?,?, '',?,?,?,?)";
    $stmt = $conn->prepare($sql_user);
    $stmt->bind_param("ssssss", $nombre, $apellidos, $email, $pass, $telefono, $rol);
    $stmt->execute();
    $id_usuario_nuevo = $conn->insert_id;

    if ($rol === 'Candidato') {
        $curp = trim($_POST['curp']); // Limpiamos CURP
        $fecha_nac = $_POST['fecha_nacimiento'];
        $genero = $_POST['genero'];
        $estudio = $_POST['nivel_estudio'];

        $sql_candidato = "INSERT INTO candidato (id_usuario, curp, fecha_nacimiento, genero, nivel_estudio) VALUES (?,?,?,?,?)";
        $stmt2 = $conn->prepare($sql_candidato);
        $stmt2->bind_param("issss", $id_usuario_nuevo, $curp, $fecha_nac, $genero, $estudio);
        $stmt2->execute();

    } elseif ($rol === 'Empleador') {
        $empresa = trim($_POST['nombre_empresa']);
        $rfc = trim($_POST['rfc']); // Limpiamos RFC
        $direccion = trim($_POST['direccion_empresa']);
        $puesto = "Reclutador";

        $sql_empleador = "INSERT INTO empleador (id_usuario, nombre_empresa, rfc, direccion_empresa, puesto_contacto) VALUES (?,?,?,?,?)";
        $stmt3 = $conn->prepare($sql_empleador);
        $stmt3->bind_param("issss", $id_usuario_nuevo, $empresa, $rfc, $direccion, $puesto);
        $stmt3->execute();
    }

    $conn->commit();
    echo "<script>
        Swal.fire({
            title: '¡Bienvenido!',
            text: 'Tu cuenta ha sido creada exitosamente.',
            icon: 'success',
            confirmButtonColor: '#0056b3',
            confirmButtonText: 'Iniciar Sesión'
        }).then(() => {
            window.location.href = 'login.html';
        });
    </script>";

} catch (Exception $e) {
    $conn->rollback();
    $error_msg = $e->getMessage();
    
    $titulo_error = 'Error al registrar';
    $texto_error = 'Ocurrió un error inesperado.';

    if (strpos($error_msg, "Duplicate entry")!== false) {
        if (strpos($error_msg, "correo")!== false) {
            $texto_error = "El correo electrónico ya está registrado.";
        } elseif (strpos($error_msg, "curp")!== false) {
            $texto_error = "Este CURP ya pertenece a otro usuario.";
        } elseif (strpos($error_msg, "rfc")!== false) {
            $texto_error = "Este RFC ya está registrado en el sistema.";
        } else {
            $texto_error = "Ya existe un registro con estos datos.";
        }
        $titulo_error = 'Datos Duplicados';
    }

    echo "<script>
        Swal.fire({
            title: '$titulo_error',
            text: '$texto_error',
            icon: 'warning',
            confirmButtonColor: '#d33',
            confirmButtonText: 'Corregir'
        }).then(() => {
            window.history.back();
        });
    </script>";
}
echo '</body></html>';
?>