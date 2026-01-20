<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | Psicología para todos</title>
    
    <link rel="stylesheet" href="styles.css"> 
    
    <style>
        /* Estilos específicos para la caja de login - Manteniendo la consistencia visual */
        .login-container {
            max-width: 400px;
            margin: 80px auto;
            padding: 40px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .login-container h2 {
            color: #483D8B; /* Morado Oscuro */
            margin-bottom: 30px;
        }
        .login-container input[type="email"], 
        .login-container input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 1em; /* Asegura buena legibilidad */
        }
        .login-container button {
            background-color: #40E0D0; /* Turquesa de acento */
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 50px; /* Botón redondeado */
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .login-container button:hover {
            background-color: #38c7b8;
        }
        .link-registro {
            display: block;
            margin-top: 15px;
            font-size: 0.9em;
            color: #483D8B;
        }
    </style>
</head>
<body>
    <header>
        </header>

    <main>
        <div class="login-container">
            <h2>Acceso de Usuario</h2>
            
            <form action="procesar_login.php" method="POST">
                
                <label for="email" style="display: block; text-align: left; margin-bottom: 5px;">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required placeholder="tu.correo@ejemplo.com">

                <label for="password" style="display: block; text-align: left; margin-bottom: 5px;">Contraseña:</label>
                <input type="password" id="password" name="password" required placeholder="Ingresa tu contraseña">
                
                <button type="submit">Iniciar Sesión</button>
            </form>
            
            <a href="registro.php" class="link-registro">¿Aún no tienes cuenta? **Regístrate aquí.**</a>
        </div>
    </main>

    <footer>
        </footer>
</body>
</html>