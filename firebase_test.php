<?php
require __DIR__ . '/vendor/autoload.php';

use Kreait\Firebase\Factory;

$factory = (new Factory)
    ->withServiceAccount(__DIR__ . '/firebase-key.json');

$firestore = $factory->createFirestore();
$database = $firestore->database();

$document = $database->collection('prueba')->document('test');

$document->set([
    'mensaje' => 'Firebase Firestore conectado correctamente desde Docker 🎉',
    'fecha' => date('Y-m-d H:i:s')
]);

echo "✅ Conexión a Firestore exitosa";
