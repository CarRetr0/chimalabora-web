<?php
// logout.php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerrando Sesión...</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>body { font-family: sans-serif; background-color: #f0f2f5; }</style>
</head>
<body>
    <script>
        Swal.fire({
            title: '¡Hasta luego!',
            text: 'Has cerrado sesión correctamente.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false,
            timerProgressBar: true
        }).then(() => {
            window.location.href = 'login.html';
        });
    </script>
</body>
</html>