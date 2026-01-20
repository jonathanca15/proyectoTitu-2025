<?php
session_start();

// 1. Verificar la sesión: Si el usuario NO ha iniciado sesión, redirigir al login.
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php?error=acceso_denegado'); 
    exit;
}

// Los datos del usuario (email, nombre) ya están en la sesión desde procesar_login.php
$nombre_usuario = $_SESSION['user_name'] ?? 'Usuario';
$email_usuario = $_SESSION['user_email'] ?? 'N/A';

// 2. Aquí iría el código para consultar Firestore si necesitaras datos que NO están en la sesión
// Por ahora, usamos solo los datos de la sesión para la fluidez.

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cuenta | Perfil</title>
    <link rel="stylesheet" href="styles.css"> 
    <style>
        .perfil-container { max-width: 800px; margin: 50px auto; padding: 30px; background-color: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .perfil-card { border: 1px solid #ccc; padding: 20px; border-radius: 8px; margin-bottom: 20px; text-align: left; }
        .perfil-card h3 { color: #483D8B; border-bottom: 2px solid #40E0D0; padding-bottom: 5px; }
        .data-label { font-weight: bold; margin-top: 10px; display: block; }
        .logout-btn { background-color: #A00; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
    </style>
</head>
<body>
    <header>
        </header>
    <main>
        <div class="perfil-container">
            <h1>Hola, <?= htmlspecialchars($nombre_usuario) ?>!</h1>
            
            <div class="perfil-card">
                <h3>👥 Mi Perfil</h3>
                <span class="data-label">Correo:</span>
                <p><?= htmlspecialchars($email_usuario) ?></p>
                <span class="data-label">ID de Usuario:</span>
                <p><?= htmlspecialchars($_SESSION['user_id']) ?></p>
                
                <a href="cerrar_sesion.php" class="logout-btn">Cerrar Sesión</a>
            </div>

            <div class="perfil-card">
                <h3>📅 Próximas Consultas Agendadas</h3>
                <p>Aquí se mostrarían las citas futuras que agendaste a través de Calendly o tu sistema de reservas.</p>
                <p style="color: #666;">
                    *(Para una funcionalidad real, necesitarías guardar los detalles de la cita de Calendly en Firestore)*
                </p>
                
                <p>No tienes citas agendadas.</p>
                <a href="agendar_consulta.php" style="color: #40E0D0;">Agendar Nueva Cita</a>
            </div>

        </div>
    </main>
    <footer>
        </footer>
</body>
</html>