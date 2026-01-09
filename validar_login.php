<?php
// validar_login.php
session_start();
include 'conexion.php'; 

$email = trim($_POST['email']);
$password = trim($_POST['password']); 

$sql = "SELECT id_usuario, nombre, contrasena, tipo_usuario FROM usuario WHERE correo =?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

echo '<!DOCTYPE html><html lang="es"><head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>body { font-family: sans-serif; background-color: #f0f2f5; }</style>
</head><body>';

if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    
    // Comparación Exacta (String a String)
    if ($password === $fila['contrasena']) {
        $_SESSION['usuario'] = $fila['nombre'];
        $_SESSION['rol'] = $fila['tipo_usuario'];
        
        echo "<script>
            let timerInterval;
            Swal.fire({
                title: '¡Bienvenido!',
                html: 'Iniciando sesión como <b>". $fila['nombre']. "</b>',
                timer: 1500,
                timerProgressBar: true,
                didOpen: () => {
                    Swal.showLoading();
                },
                willClose: () => {
                    clearInterval(timerInterval);
                }
            }).then((result) => {
                window.location.href = 'panel.php';
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                title: 'Contraseña Incorrecta',
                text: 'Verifica que no tengas mayúsculas activadas.',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'Intentar de nuevo'
            }).then(() => {
                window.history.back();
            });
        </script>";
    }
} else {
    echo "<script>
        Swal.fire({
            title: 'Cuenta no encontrada',
            text: 'El correo no está registrado.',
            icon: 'warning',
            confirmButtonText: 'Registrarme'
        }).then(() => {
            window.location.href = 'registro.html';
        });
    </script>";
}

echo '</body></html>';
$stmt->close();
$conn->close();
?>