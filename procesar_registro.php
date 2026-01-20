<?php
session_start();

// Asegurar que solo se procese la petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro.php');
    exit;
}

// =========================================================
// 1. CONFIGURACIÓN INICIAL Y LIBRERÍAS
// =========================================================
$autoload_path = __DIR__ . '/vendor/autoload.php';

if (!file_exists($autoload_path)) {
    die("Error crítico: El sistema de autoload de Composer no se encontró. Vuelva a ejecutar composer install.");
}


require $autoload_path;

use Kreait\Firebase\Factory; 
use Kreait\Firebase\Auth;

$credenciales_json = __DIR__ . '/firebase-key.json'; 
$project_id = 'pagpsic'; 


// =========================================================
// 2. INICIALIZACIÓN DE FIRESTORE
// =========================================================

try {
  

    $factory = (new Factory)
        ->withServiceAccount($credenciales_json)
        ->withProjectId($project_id);

    $auth = $factory->createAuth();
    
    
} catch (\Exception $e) {
    
    error_log("FIREBASE ERROR: " . $e->getMessage()); 
    header('Location: registro.php?error=fallo_servidor'); 
    exit;
}


// =========================================================
// 3. OBTENER, SANITIZAR Y VALIDAR DATOS DEL FORMULARIO
// =========================================================

$nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_FULL_SPECIAL_CHARS); 
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';


if (!$nombre || !$email || empty($password) || empty($password_confirm)) {
    header('Location: registro.php?error=campos_vacios');
    exit;
}


if ($password !== $password_confirm) {
    header('Location: registro.php?error=password_match');
    exit;
}

// =========================================================
// 4. VERIFICAR DUPLICADOS Y HASHEAR CONTRASEÑA
// =========================================================

try {
    // 🛑 ESTE BLOQUE ES LA CLAVE: Firebase Authentication crea el usuario de forma segura.
    $userProperties = [
        'email' => $email,
        'password' => $password, // Firebase hashea la contraseña por ti
        'displayName' => $nombre,
    ];
    
    // CREAR USUARIO
    $auth->createUser($userProperties);
    
    // ÉXITO: Redireccionar al login
    header('Location: login.php?success=registro'); 
    exit;
    
} catch (\Kreait\Firebase\Exception\Auth\EmailExists $e) {
    header('Location: registro.php?error=email_existente'); 
    exit;

} catch (\Kreait\Firebase\Exception\Auth\WeakPassword $e) {
    header('Location: registro.php?error=contraseña_debil'); 
    exit;

} catch (\Exception $e) {
    // El problema de conexión o credenciales (si la conexión falló arriba)
    error_log("Firebase Auth Error: " . $e->getMessage()); 
    header('Location: registro.php?error=fallo_servidor');
    exit;
}