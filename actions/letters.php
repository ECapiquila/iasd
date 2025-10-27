<?php
require __DIR__ . '/../autoload.php';

use Core\Auth;
use Core\Security;
use Core\Response;
use App\Models\RecommendationLetter;
use App\Models\AuditLog;

Auth::startSession();
if (!Auth::check()) {
    Response::redirect('/auth/login');
}

$security = require __DIR__ . '/../config/security.php';
if (!Security::validateCsrf($_POST[$security['csrf_token_name']] ?? '')) {
    $_SESSION['flash']['danger'][] = 'Token inválido.';
    Response::back();
}

$action = $_POST['action'] ?? '';
$letterModel = new RecommendationLetter();
$audit = new AuditLog();

switch ($action) {
    case 'request_letter':
        $letterId = $letterModel->create(Auth::user()['id'], (int)$_POST['to_church_id']);
        $audit->log(Auth::user()['id'], 'request_letter', 'recommendation_letters', $letterId, []);
        $_SESSION['flash']['success'][] = 'Pedido de carta enviado aos líderes.';
        Response::redirect('/letters');
        break;
    default:
        Response::redirect('/letters');
}
