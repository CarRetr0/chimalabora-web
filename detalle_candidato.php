<?php
session_start();
include 'conexion.php';

// Validar sesión de Empleador
if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Empleador' ||!isset($_GET['id'])) {
    header("Location: panel.php");
    exit;
}

$id_solicitud = $_GET['id'];
$nombre_usuario = $_SESSION['usuario'];

$sql = "SELECT u.nombre, u.apellido_paterno, u.correo, u.telefono, 
               c.nivel_estudio, c.titulo_profesional, c.descripcion_perfil, c.fecha_nacimiento, c.genero,
               v.titulo_puesto
        FROM solicitud s
        JOIN vacante v ON s.id_vacante = v.id_vacante
        JOIN empleador e ON v.id_empleador = e.id_empleador
        JOIN usuario u_emp ON e.id_usuario = u_emp.id_usuario
        JOIN candidato c ON s.id_candidato = c.id_candidato
        JOIN usuario u ON c.id_usuario = u.id_usuario
        WHERE s.id_solicitud =? AND u_emp.nombre =?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $id_solicitud, $nombre_usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Acceso denegado o solicitud no encontrada.";
    exit;
}

$candidato = $result->fetch_assoc();

// Calcular edad en PHP para usarla fácil en el copiado
$fecha_nac = date_create($candidato['fecha_nacimiento']);
$hoy = date_create('today');
$edad = date_diff($fecha_nac, $hoy)->y;
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <title>Perfil del Candidato | ChimaLabora</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="auth-wrapper" style="align-items: flex-start; padding-top: 2rem;">
        <div class="auth-card" style="max-width: 800px; text-align: left;">
            <a href="ver_candidatos.php" class="btn btn-outline" style="width: auto; margin-bottom: 2rem;">← Volver a la lista</a>

            <header style="border-bottom: 1px solid #eee; padding-bottom: 1.5rem; margin-bottom: 1.5rem;">
                <span class="badge" style="float:right;">Postulante para: <?php echo htmlspecialchars($candidato['titulo_puesto']);?></span>
                <h1 style="color: var(--color-primary); margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($candidato['nombre']. ' '. $candidato['apellido_paterno']);?>
                </h1>
                <h3 style="color: #666;">
                    <?php echo htmlspecialchars($candidato['titulo_profesional']?? 'Sin título profesional');?>
                </h3>
            </header>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                <div>
                    <h4 style="color:var(--color-primary);">Información Personal</h4>
                    <p><strong>Edad:</strong> <?php echo $edad;?> años</p>
                    <p><strong>Género:</strong> <?php echo htmlspecialchars($candidato['genero']);?></p>
                    <p><strong>Nivel de Estudios:</strong> <?php echo htmlspecialchars($candidato['nivel_estudio']);?></p>
                </div>
            </div>

            <section style="margin-bottom: 2rem;">
                <h3 style="color: var(--color-primary-dark); margin-bottom: 0.5rem;">Perfil y Habilidades</h3>
                <p style="white-space: pre-line; line-height: 1.8; background: #f9f9f9; padding: 1rem; border-radius: 8px;">
                    <?php echo htmlspecialchars($candidato['descripcion_perfil']?? 'El candidato no ha agregado una descripción.');?>
                </p>
            </section>

            <div style="background: var(--color-secondary); padding: 1.5rem; border-radius: 8px; text-align: center; margin-top: 3rem;">
                <h3 style="margin-bottom: 1rem; color: var(--color-primary-dark);">Datos de Contacto</h3>
                <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">
                    <?php echo htmlspecialchars($candidato['telefono']);?> <br>
                    <?php echo htmlspecialchars($candidato['correo']);?>
                </p>
                
                <div style="display: flex; gap: 1rem; justify-content: center;">
                    <button onclick="copiarDatos()" class="btn btn-outline" style="width: auto; background: white; border-color: #28a745; color: #28a745;">
                        Copiar Ficha
                    </button>
                    
                    <a href="mailto:<?php echo htmlspecialchars($candidato['correo']);?>" 
                       class="btn btn-primary" 
                       style="width: auto;">
                       Enviar Correo
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copiarDatos() {
            // 1. Recolectamos los datos directamente de PHP para mayor limpieza
            const nombre = "<?php echo htmlspecialchars($candidato['nombre']. ' '. $candidato['apellido_paterno']);?>";
            const titulo = "<?php echo htmlspecialchars($candidato['titulo_profesional']?? 'N/A');?>";
            const edad = "<?php echo $edad;?>";
            const genero = "<?php echo htmlspecialchars($candidato['genero']);?>";
            const estudios = "<?php echo htmlspecialchars($candidato['nivel_estudio']);?>";
            const vacante = "<?php echo htmlspecialchars($candidato['titulo_puesto']);?>";
            const tel = "<?php echo htmlspecialchars($candidato['telefono']);?>";
            const email = "<?php echo htmlspecialchars($candidato['correo']);?>";

            // 2. Construimos un formato legible para pegar en WhatsApp, Excel o notas
            const ficha = `FICHA DE CANDIDATO - CHIMALABORA\n\n` +
                          `NOMBRE: ${nombre}\n` +
                          `PERFIL: ${titulo}\n` +
                          `VACANTE: ${vacante}\n\n` +
                          `ℹINFORMACIÓN PERSONAL:\n` +
                          `   • Edad: ${edad} años\n` +
                          `   • Género: ${genero}\n` +
                          `   • Estudios: ${estudios}\n\n` +
                          `CONTACTO:\n` +
                          `   • Tel: ${tel}\n` +
                          `   • Email: ${email}`;

            // 3. Copiamos al portapapeles
            navigator.clipboard.writeText(ficha).then(() => {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: '¡Ficha copiada al portapapeles!'
                });
            }).catch(err => {
                Swal.fire('Error', 'No se pudo copiar automáticamente', 'error');
            });
        }
    </script>
</body>
</html>