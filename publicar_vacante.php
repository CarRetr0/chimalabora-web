<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol']!= 'Empleador') {
    echo "<script>alert('Acceso exclusivo para Empleadores.'); window.location.href='panel.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar Vacante</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card" style="max-width: 800px; text-align: left;">
            <header class="brand-header" style="text-align: center;">
                <h2 class="brand-title">Nueva Vacante</h2>
                <p class="brand-subtitle">Encuentra al talento local ideal</p>
            </header>
            <form action="guardar_vacante.php" method="POST">
                <div class="form-group">
                    <label class="form-label">Título del Puesto</label>
                    <input type="text" name="titulo" class="form-input" placeholder="Ej. Auxiliar Administrativo" required>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label">Salario Mensual ($)</label>
                        <input type="number" name="salario" class="form-input" placeholder="Ej. 8000">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label">Ubicación (Barrio/Colonia)</label>
                        <input type="text" name="ubicacion" class="form-input" placeholder="Ej. San Agustín" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Descripción del Puesto</label>
                    <textarea name="descripcion" class="form-input" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Requisitos</label>
                    <textarea name="requisitos" class="form-input" rows="4" required></textarea>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <a href="panel.php" class="btn btn-outline" style="text-align: center;">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Publicar Oferta</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>