

<?php
// =========================================================
// 1. CONFIGURACIÓN INICIAL Y CARGA DE LIBRERÍAS
// =========================================================

require __DIR__ . '/vendor/autoload.php';

use Google\Cloud\Firestore\FirestoreClient;

$credenciales_json = __DIR__ . '/firebase-key.json'; 


// =================================
// 2. INICIALIZACIÓN DE FIRESTORE
// ==================================

$project_id = 'pagPsic'; 

try {
    $firestore = new FirestoreClient([
        'keyFilePath' => $credenciales_json,
        'projectId' => $project_id, 
    ]);
} catch (\Exception $e) {
    die("Error de conexión a Firestore. Revisa las credenciales y el Project ID: " . $e->getMessage());
}

// ===========================================
// 3. PROCESAMIENTO Y LIMPIEZA DE DATOS
// ===========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método de solicitud no permitido.");
}
$datos_registro = [];

$datos_registro['nombre'] = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$datos_registro['apellidos'] = filter_input(INPUT_POST, 'apellidos', FILTER_SANITIZE_STRING);
$datos_registro['email'] = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$datos_registro['fecha_nacimiento'] = filter_input(INPUT_POST, 'fechanacimiento', FILTER_SANITIZE_STRING); 
$datos_registro['genero'] = filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_STRING);

$datos_registro['ingreso_mensual'] = filter_input(INPUT_POST, 'ingreso_mensual', FILTER_VALIDATE_FLOAT);
$datos_registro['dependientes_cant'] = filter_input(INPUT_POST, 'dependientes_cant', FILTER_VALIDATE_INT);
$datos_registro['urgencia_terapia'] = filter_input(INPUT_POST, 'urgencia', FILTER_VALIDATE_INT);
$datos_registro['afectacion_diaria'] = filter_input(INPUT_POST, 'afectacion_diaria', FILTER_VALIDATE_INT);

$datos_registro['tarifa_calculada'] = filter_input(INPUT_POST, 'tarifa_calculada', FILTER_VALIDATE_FLOAT);

$datos_registro['motivo_principal'] = filter_input(INPUT_POST, 'motivo_principal', FILTER_SANITIZE_STRING);
$datos_registro['parentesco_detalle'] = filter_input(INPUT_POST, 'parentesco_detalle', FILTER_SANITIZE_STRING); 
$datos_registro['objetivo_terapia'] = filter_input(INPUT_POST, 'objetivo_terapia', FILTER_SANITIZE_STRING);

$datos_registro['fecha_envio'] = new \DateTime(); 

// ============================
// 4. ESCRITURA EN FIRESTORE
// =============================

$coleccion_nombre = 'respuestas_cuestionario';

try {
    $coleccion = $firestore->collection($coleccion_nombre);
    $coleccion->add($datos_registro);
    
    header('Location: agendar_consulta.html'); 
    exit;
    
} catch (\Exception $e) {
    // Mostrar un error al usuario o loguear el error
    die("<h1>Error al guardar los datos</h1><p>Algo salió mal al contactar a la base de datos. Por favor, inténtalo de nuevo.</p>Detalle del error: " . $e->getMessage());
}
?>