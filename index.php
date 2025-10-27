<?php
/**
 * Bootstrap para alojamentos onde o DocumentRoot aponta para a raíz do projecto.
 * Redirecciona todo o tráfego para o front controller em /public.
 */
$publicIndex = __DIR__ . '/public/index.php';

if (!is_file($publicIndex)) {
    http_response_code(500);
    echo 'Ficheiro principal não encontrado.';
    exit;
}

require $publicIndex;
