<?php
use Core\Auth;
Auth::startSession();
$env = require __DIR__ . '/../../.env.php';
$app = require __DIR__ . '/../../config/app.php';
setlocale(LC_ALL, 'pt_AO.utf8');
?>
<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($app['name'] ?? 'Rede Social Adventista Angola'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/custom.css">
</head>
<body class="bg-light">
