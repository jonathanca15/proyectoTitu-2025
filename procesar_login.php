<?php

session_start();

// Activa la visualización de errores para diagnosticar cualquier fallo de ejecución final
ini_set('display_errors', 1); 
error_reporting(E_ALL); 


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// =========================================================
// 1. CONFIGURACIÓN INICIAL Y LIBRERÍAS
// =========================================================

$autoload_path = __DIR__ . '/vendor/autoload.php';

if (!file_exists($autoload_path)) {
    die("Error crítico: El sistema de autoload de Composer no se encontró.");
}

require $autoload_path;

use Kreait\Firebase\Factory; 

// Configuración de Credenciales
$credenciales_json = __DIR__ . '/firebase-key.json'; 
$project_id = 'pagpsic'; 
$coleccion_usuarios = 'usuarios'; 


// ================================
// 2. INICIALIZACIÓN DE FIRESTORE
// ================================

try {
    
    $factory = (new Factory)
        ->withServiceAccount($credenciales_json)
        ->withProjectId($project_id);

    $firestore = $factory->createFirestore()->database(); 
    
} catch (\Exception $e) {
    // redirección en caso de fallo crítico al inicializar Firestore
    header('Location: login.php?error=fallo_servidor'); 
    error_log("FIREBASE ERROR: " . $e->getMessage()); 
    exit;
}
// ==============================
// 3. OBTENER Y SANITIZAR DATOS
// =============================

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!$email || empty($password)) {
    header('Location: login.php?error=campos_vacios');
    exit;
}

// ===========================================
// 4. BUSCAR USUARIO Y VERIFICAR CONTRASEÑA
// ===========================================

try {
    $usuarios_collection = $firestore->collection($coleccion_usuarios);
    $query = $usuarios_collection->where('email', '=', $email)->limit(1);
    $snapshot = $query->documents();

    if ($snapshot->isEmpty()) {
        header('Location: login.php?error=credenciales_invalidas');
        exit;
    }

    $document = $snapshot->rows()[0];
    $datos_usuario = $document->data();
    
    $password_hashed = $datos_usuario['password'] ?? '';
    
    // Verifica1ón básica del hash de la contraseña
    if (empty($password_hashed) || !is_string($password_hashed) || strlen($password_hashed) < 60) {
        header('Location: login.php?error=fallo_datos_usuario'); 
        exit;
    }

    // Comparación de contraseña
    if (password_verify($password, $password_hashed)) {
        
        
        $_SESSION['logged_in'] = true;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $datos_usuario['nombre'] ?? 'Usuario'; 
        $_SESSION['user_id'] = $document->id(); 
        
        // REDIRECCIÓN FINAL EXITOSA
        header('Location: mi_cuenta.php'); 
       
        exit;
        
    } else {
        // Contraseña incorrecta
        header('Location: login.php?error=credenciales_invalidas');
        exit;
    }

} catch (\Exception $e) {
    // Error al consultar la base de datos
    header('Location: login.php?error=fallo_servidor');
    error_log("Firestore Query Error: " . $e->getMessage());
    exit;
}