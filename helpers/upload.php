<?php

declare(strict_types=1);

use Core\Security;

function upload_file(array $file, string $directory, string $type = 'image'): array
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Falha no upload.'];
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!Security::isUploadAllowed($type, $extension)) {
        return ['success' => false, 'message' => 'Extensão não permitida.'];
    }

    $config = require __DIR__ . '/../config/security.php';
    if ($file['size'] > $config['max_upload_size']) {
        return ['success' => false, 'message' => 'Ficheiro excede o tamanho máximo permitido.'];
    }

    $filename = uniqid($type . '_', true) . '.' . $extension;
    $destination = $directory . '/' . $filename;

    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'message' => 'Não foi possível mover o ficheiro.'];
    }

    return ['success' => true, 'path' => $filename];
}
