<?php
// ============================================================
// CONFIGURACIÓN DE CLOUDINARY
// ============================================================

define('CLOUDINARY_CLOUD_NAME', 'dxa9llqxo');
define('CLOUDINARY_API_KEY',    '545383668787966');
define('CLOUDINARY_API_SECRET', 'qET-_y_FDNOCE7-VHV03TvOh1Xo');
define('CLOUDINARY_UPLOAD_PRESET', 'citas_evidencias');

// Restricciones de archivo
define('MAX_FILE_SIZE',  5242880);  // 5 MB
define('ALLOWED_TYPES',  ['image/jpeg', 'image/jpg', 'image/png', 'image/webp']);
define('MAX_WIDTH',  1920);
define('MAX_HEIGHT', 1920);

// ============================================================
// HELPER: validar imagen subida
// Retorna null si está bien, o un string con el error.
// ============================================================
function validarImagenSubida(array $file): ?string
{
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        return 'El archivo excede el tamaño máximo permitido (5 MB).';
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return 'Error al subir el archivo. Código: ' . $file['error'];
    }
    if (!in_array($file['type'], ALLOWED_TYPES, true)) {
        return 'Tipo de archivo no permitido. Solo se aceptan: JPEG, PNG, WebP.';
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        return 'El archivo excede 5 MB.';
    }

    // Verificar MIME real del contenido
    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeReal = $finfo->file($file['tmp_name']);
    if (!in_array($mimeReal, ALLOWED_TYPES, true)) {
        return 'El archivo no es una imagen válida.';
    }

    // Verificar dimensiones máximas
    $dim = @getimagesize($file['tmp_name']);
    if ($dim === false) {
        return 'No se pudo leer las dimensiones de la imagen.';
    }
    if ($dim[0] > MAX_WIDTH || $dim[1] > MAX_HEIGHT) {
        return 'La imagen excede el tamaño máximo permitido (' . MAX_WIDTH . 'x' . MAX_HEIGHT . ' px).';
    }

    return null;
}

// ============================================================
// HELPER: subir imagen a Cloudinary (sin SDK, usando cURL)
// Retorna ['url' => '...', 'public_id' => '...'] o false
// ============================================================
function cloudinaryUpload(string $filePath, string $folder = 'citas_evidencias'): array|false
{
    if (!file_exists($filePath) || !is_readable($filePath)) {
        return false;
    }

    $fileContent = file_get_contents($filePath);
    if ($fileContent === false || strlen($fileContent) === 0) {
        return false;
    }

    $timestamp = time();
    $boundary  = '----CloudinaryUpload' . uniqid();
    $mimeReal  = (new finfo(FILEINFO_MIME_TYPE))->file($filePath);

    // Construir body multipart
    $body = '';
    
    // Campo: file (binario)
    $body .= "--{$boundary}\r\n";
    $body .= 'Content-Disposition: form-data; name="file"; filename="' . basename($filePath) . "\"\r\n";
    $body .= "Content-Type: {$mimeReal}\r\n\r\n";
    $body .= $fileContent . "\r\n";

    // Campos de texto (usando upload_preset, sin firma)
    $textFields = [
        'upload_preset' => CLOUDINARY_UPLOAD_PRESET,
        'api_key'       => CLOUDINARY_API_KEY,
        'timestamp'     => $timestamp,
    ];

    foreach ($textFields as $key => $value) {
        $body .= "--{$boundary}\r\n";
        $body .= "Content-Disposition: form-data; name=\"{$key}\"\r\n\r\n";
        $body .= $value . "\r\n";
    }
    $body .= "--{$boundary}--\r\n";

    // Realizar petición con cURL
    $url = 'https://api.cloudinary.com/v1_1/' . CLOUDINARY_CLOUD_NAME . '/image/upload';

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: multipart/form-data; boundary={$boundary}",
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        error_log("[Cloudinary] Upload falló. HTTP {$httpCode}");
        return false;
    }

    $data = json_decode($response, true);
    if (!isset($data['secure_url'], $data['public_id'])) {
        error_log("[Cloudinary] Respuesta inválida: " . ($data['error']['message'] ?? 'error desconocido'));
        return false;
    }

    return [
        'url'       => $data['secure_url'],
        'public_id' => $data['public_id'],
    ];
}

// ============================================================
// HELPER: eliminar imagen de Cloudinary por public_id
// Retorna true si Cloudinary confirmó eliminación
// ============================================================
function cloudinaryDelete(string $publicId): bool
{
    $timestamp = time();
    $params    = [
        'public_id' => $publicId,
        'timestamp' => $timestamp,
    ];

    ksort($params);
    $toSign    = http_build_query($params, '', '&') . CLOUDINARY_API_SECRET;
    $signature = sha1($toSign);

    $postData = http_build_query(array_merge($params, [
        'signature' => $signature,
        'api_key'   => CLOUDINARY_API_KEY,
    ]));

    $url = 'https://api.cloudinary.com/v1_1/' . CLOUDINARY_CLOUD_NAME . '/image/destroy';

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    curl_close($ch);

    if ($response === false) {
        return false;
    }

    $data = json_decode($response, true);
    return (isset($data['result']) && $data['result'] === 'ok');
}
?>