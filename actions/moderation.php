<?php
require __DIR__ . '/../autoload.php';

use Core\Auth;
use Core\Security;
use Core\Response;
use App\Policies\RolePolicy;
use App\Models\AuditLog;

Auth::startSession();
if (!Auth::check() || !RolePolicy::hasPermission('moderation.manage')) {
    Response::redirect('/feed');
}

$security = require __DIR__ . '/../config/security.php';
if (!Security::validateCsrf($_POST[$security['csrf_token_name']] ?? '')) {
    $_SESSION['flash']['danger'][] = 'Token inválido.';
    Response::back();
}

$action = $_POST['action'] ?? '';
$audit = new AuditLog();

switch ($action) {
    case 'approve_post':
        $audit->log(Auth::user()['id'], 'approve_post', 'posts', (int)$_POST['post_id'], ['reason' => $_POST['reason'] ?? null]);
        $_SESSION['flash']['success'][] = 'Publicação aprovada.';
        Response::back();
        break;
    case 'reject_post':
        $audit->log(Auth::user()['id'], 'reject_post', 'posts', (int)$_POST['post_id'], ['reason' => $_POST['reason'] ?? null]);
        $_SESSION['flash']['warning'][] = 'Publicação rejeitada.';
        Response::back();
        break;
    default:
        Response::redirect('/feed');
}
