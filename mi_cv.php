<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Candidato') {
    header("Location: panel.php");
    exit;
}

$nombre_usuario = $_SESSION['usuario'];

// Obtener datos actuales
$sql = "SELECT u.nombre, u.apellido_paterno, u.telefono, u.correo, c.* 
        FROM candidato c 
        JOIN usuario u ON c.id_usuario = u.id_usuario 
        WHERE u.nombre =?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$res = $stmt->get_result();
$datos = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <title>Mi CV | ChimaLabora</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card" style="max-width: 800px; text-align: left;">
            <header class="brand-header">
                <h2 class="brand-title">Editar mi Perfil Profesional</h2>
            </header>

            <form action="guardar_cv.php" method="POST">
                <h3 style="color:var(--color-primary); margin-bottom:1rem;">Información Personal</h3>
                
                <div class="form-group">
                    <label class="form-label">Nombre Completo</label>
                    <input type="text" class="form-input" value="<?php echo htmlspecialchars($datos['nombre']. ' '. $datos['apellido_paterno']);?>" disabled style="background:#f0f0f0;">
                    <small>Para cambiar tu nombre contacta a soporte.</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Teléfono de Contacto</label>
                    <input type="tel" name="telefono" class="form-input" value="<?php echo htmlspecialchars($datos['telefono']);?>" required>
                </div>

                <h3 style="color:var(--color-primary); margin:1.5rem 0 1rem;">Perfil Profesional</h3>

                <div class="form-group">
                    <label class="form-label">Título Profesional / Oficio</label>
                    <input type="text" name="titulo_profesional" class="form-input" placeholder="Ej. Contador Público, Electricista, Estudiante..." value="<?php echo htmlspecialchars($datos['titulo_profesional']?? '');?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Nivel de Estudios</label>
                    <select name="nivel_estudio" class="form-select">
                        <option value="Secundaria" <?php if($datos['nivel_estudio']=='Secundaria') echo 'selected';?>>Secundaria</option>
                        <option value="Bachillerato" <?php if($datos['nivel_estudio']=='Bachillerato') echo 'selected';?>>Bachillerato</option>
                        <option value="Licenciatura" <?php if($datos['nivel_estudio']=='Licenciatura') echo 'selected';?>>Licenciatura</option>
                        <option value="Posgrado" <?php if($datos['nivel_estudio']=='Posgrado') echo 'selected';?>>Posgrado</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Descripción del Perfil (Experiencia y Habilidades)</label>
                    <textarea name="descripcion_perfil" class="form-input" rows="6" placeholder="Cuéntanos sobre tu experiencia laboral, tus habilidades principales y qué estás buscando..."><?php echo htmlspecialchars($datos['descripcion_perfil']?? '');?></textarea>
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <a href="panel.php" class="btn btn-outline" style="text-align: center;">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>