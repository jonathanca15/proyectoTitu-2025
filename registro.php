<?php
session_start();

// 1. Redirección si el usuario ya está logueado
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: index.html'); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario | Psicología para todos</title>
    
    <link rel="stylesheet" href="styles.css"> 
    
    <style>
        /* [Tus estilos CSS están aquí y son correctos] */
        .registro-container {
            max-width: 450px;
            margin: 50px auto;
            padding: 40px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .registro-container h2 { color: #483D8B; margin-bottom: 30px; }
        .registro-container input:not([type="submit"]) { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 1em; }
        .registro-container button { background-color: #40E0D0; color: white; padding: 12px 25px; border: none; border-radius: 50px; font-size: 1.1em; font-weight: 600; cursor: pointer; transition: background-color 0.3s; }
        .registro-container button:hover { background-color: #38c7b8; }
        .link-login { display: block; margin-top: 15px; font-size: 0.9em; color: #483D8B; }
        .error-message {
            color: #a00000; background-color: #ffe0e0; border: 1px solid #ff7070; padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: left; font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        </header>

    <main>
        <div class="registro-container">
            <h2>Crear una Cuenta</h2>
            
            <?php
            // ✅ BLOQUE PHP PARA MOSTRAR MENSAJES
            if (isset($_GET['error'])) {
                $error_message = '';
                
                switch ($_GET['error']) {
                    case 'password_match':
                        $error_message = 'Las contraseñas no coinciden. Inténtalo de nuevo.';
                        break;
                    case 'registro_fallido':
                        $error_message = 'El registro falló. Es posible que el correo ya esté en uso o la contraseña sea muy débil.';
                        break;
                    case 'campos_vacios':
                        $error_message = 'Debes llenar todos los campos.';
                        break;
                    default:
                        $error_message = 'Ocurrió un error inesperado durante el registro.';
                        break;
                }
                echo '<div class="error-message">' . $error_message . '</div>';
            }
            
            if (isset($_GET['success']) && $_GET['success'] === 'registro') {
                 echo '<div style="color: green; background-color: #e6ffed; border: 1px solid green; padding: 10px; margin-bottom: 15px; border-radius: 4px; font-weight: bold;">¡Registro exitoso! Ya puedes iniciar sesión.</div>';
            }
            ?>
            
            <form action="procesar_registro.php" method="POST">
                
                <label for="nombre" style="display: block; text-align: left; margin-bottom: 5px;">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre y apellidos">

                <label for="email" style="display: block; text-align: left; margin-bottom: 5px;">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required placeholder="tu.correo@ejemplo.com">

                <label for="password" style="display: block; text-align: left; margin-bottom: 5px;">Contraseña:</label>
                <input type="password" id="password" name="password" required placeholder="Mínimo 6 caracteres">

                <label for="password_confirm" style="display: block; text-align: left; margin-bottom: 5px;">Confirmar Contraseña:</label>
                <input type="password" id="password_confirm" name="password_confirm" required placeholder="Repite la contraseña">
                
                <button type="submit">Registrarse</button>
            </form>
            
            <a href="login.php" class="link-login">¿Ya tienes cuenta? Inicia sesión aquí.</a>
        </div>
    </main>

    <footer>
        </footer>
</body>
</html>