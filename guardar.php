

<?php
// =========================================================
// 1. CONFIGURACIÓN INICIAL Y CARGA DE LIBRERÍAS
// =========================================================

// Incluir el cargador automático de Composer (esencial para usar Firebase)
require __DIR__ . '/vendor/autoload.php';

use Google\Cloud\Firestore\FirestoreClient;

// Ruta a tu archivo de credenciales (firebase-key.json)
// __DIR__ asegura que la ruta sea absoluta desde la ubicación de este archivo.
$credenciales_json = __DIR__ . '/firebase-key.json'; 

// --- Configuración de CORS (Solo si estás probando desde un servidor local diferente al de PHP) ---
// header("Access-Control-Allow-Origin: *");
// header("Content-Type: application/json; charset=UTF-8");

// =========================================================
// 2. INICIALIZACIÓN DE FIRESTORE
// =========================================================

// NOTA: Reemplaza 'pagPsic' con el ID real de tu proyecto Firebase si es diferente
$project_id = 'pagPsic'; 

try {
    $firestore = new FirestoreClient([
        'keyFilePath' => $credenciales_json,
        'projectId' => $project_id, 
    ]);
} catch (\Exception $e) {
    // Si la conexión falla, muestra un error y detiene el script
    die("Error de conexión a Firestore. Revisa las credenciales y el Project ID: " . $e->getMessage());
}

// =========================================================
// 3. PROCESAMIENTO Y LIMPIEZA DE DATOS
// =========================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método de solicitud no permitido.");
}

// Inicializar un array para guardar los datos limpios
$datos_registro = [];

// Recibir y sanear los datos del formulario (Usando filter_input para mayor seguridad)
// NOTA: Debes agregar todos los campos que tu formulario envía.
$datos_registro['nombre'] = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$datos_registro['apellidos'] = filter_input(INPUT_POST, 'apellidos', FILTER_SANITIZE_STRING);
$datos_registro['email'] = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$datos_registro['fecha_nacimiento'] = filter_input(INPUT_POST, 'fechanacimiento', FILTER_SANITIZE_STRING); // Y/O convertir a DateTime
$datos_registro['genero'] = filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_STRING);

// Campos numéricos y con validación:
$datos_registro['ingreso_mensual'] = filter_input(INPUT_POST, 'ingreso_mensual', FILTER_VALIDATE_FLOAT);
$datos_registro['dependientes_cant'] = filter_input(INPUT_POST, 'dependientes_cant', FILTER_VALIDATE_INT);
$datos_registro['urgencia_terapia'] = filter_input(INPUT_POST, 'urgencia', FILTER_VALIDATE_INT);
$datos_registro['afectacion_diaria'] = filter_input(INPUT_POST, 'afectacion_diaria', FILTER_VALIDATE_INT);

// Campo calculado por JavaScript (asumimos que lo enviarás como campo oculto o parte del POST)
// Debes asegurarte de añadir este campo al final de tu formulario HTML
$datos_registro['tarifa_calculada'] = filter_input(INPUT_POST, 'tarifa_calculada', FILTER_VALIDATE_FLOAT);


// Campos de texto largo y condicionales
$datos_registro['motivo_principal'] = filter_input(INPUT_POST, 'motivo_principal', FILTER_SANITIZE_STRING);
$datos_registro['parentesco_detalle'] = filter_input(INPUT_POST, 'parentesco_detalle', FILTER_SANITIZE_STRING); // Condicional
$datos_registro['objetivo_terapia'] = filter_input(INPUT_POST, 'objetivo_terapia', FILTER_SANITIZE_STRING);


// Añadir la fecha de registro para la DB
$datos_registro['fecha_envio'] = new \DateTime(); 

// =========================================================
// 4. ESCRITURA EN FIRESTORE
// =========================================================

// Nombre de la colección (debe coincidir con la que creaste en Firebase)
$coleccion_nombre = 'respuestas_cuestionario';

try {
    $coleccion = $firestore->collection($coleccion_nombre);
    
    // Añade el documento, Firebase generará un ID único automáticamente
    $coleccion->add($datos_registro);
    
    // ÉXITO: Redireccionar a una página de confirmación
    header('Location: agendar_consulta.html'); 
    exit;
    
} catch (\Exception $e) {
    // FALLO: Mostrar un error al usuario o loguear el error
    die("<h1>Error al guardar los datos</h1><p>Algo salió mal al contactar a la base de datos. Por favor, inténtalo de nuevo.</p>Detalle del error: " . $e->getMessage());
}
?>