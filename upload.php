<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Directorio donde se guardará el archivo
$directorio = 'Docs/';

// Verificar si se envió un archivo
if (!isset($_FILES['jsonFile'])) {
    http_response_code(400);
    echo json_encode([
        "Error" => 1,
        "Message" => "No se recibió ningún archivo."
    ]);
    exit;
}

$archivo = $_FILES['jsonFile'];

// Validar que sea un archivo JSON
$extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
if ($extension !== 'json') {
    http_response_code(400);
    echo json_encode([
        "Error" => 1,
        "Message" => "Solo se permiten archivos JSON."
    ]);
    exit;
}

// Validar el contenido del archivo
$contenido = file_get_contents($archivo['tmp_name']);
$json = json_decode($contenido);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode([
        "Error" => 1,
        "Message" => "El archivo no contiene un JSON válido: " . json_last_error_msg()
    ]);
    exit;
}

// Verificar la estructura básica del JSON
if (!isset($json->ListaDocumentos) && !isset($json['ListaDocumentos'])) {
    http_response_code(400);
    echo json_encode([
        "Error" => 1,
        "Message" => "El JSON no tiene la estructura esperada (falta ListaDocumentos)."
    ]);
    exit;
}

// Crear el directorio si no existe
if (!is_dir($directorio)) {
    if (!mkdir($directorio, 0755, true)) {
        http_response_code(500);
        echo json_encode([
            "Error" => 1,
            "Message" => "No se pudo crear el directorio de destino."
        ]);
        exit;
    }
}

// Mover el archivo a la carpeta Docs, sobrescribiendo el existente
$rutaDestino = $directorio . 'doc.json';

if (move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
    echo json_encode([
        "Error" => 0,
        "Message" => "Archivo subido y actualizado correctamente."
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "Error" => 1,
        "Message" => "Error al mover el archivo subido."
    ]);
}
?>