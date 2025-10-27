<?php
require __DIR__ . '/../autoload.php';

use Core\Auth;
use Core\Response;
use Core\Security;
use App\Models\Post;
use App\Models\AuditLog;

Auth::startSession();
if (!Auth::check()) {
    Response::redirect('/auth/login');
}

$security = require __DIR__ . '/../config/security.php';
if (!Security::validateCsrf($_POST[$security['csrf_token_name']] ?? '')) {
    $_SESSION['flash']['danger'][] = 'Token CSRF inválido.';
    Response::back();
}

$action = $_POST['action'] ?? '';
$postModel = new Post();
$audit = new AuditLog();

switch ($action) {
    case 'create_post':
        $body = Security::sanitizeHtml($_POST['body'] ?? '');
        if (strlen(trim($body)) === 0) {
            $_SESSION['flash']['danger'][] = 'A mensagem não pode estar vazia.';
            Response::back();
        }
        $postId = $postModel->createPost(Auth::user()['id'], $body, $_POST['visibility'] ?? 'publico');
        $audit->log(Auth::user()['id'], 'create', 'post', $postId, ['ip' => $_SERVER['REMOTE_ADDR'] ?? 'cli']);
        $_SESSION['flash']['success'][] = 'Publicação partilhada!';
        Response::redirect('/feed');
        break;
    case 'comment':
        $postModel->addComment((int)$_POST['post_id'], Auth::user()['id'], Security::sanitizeHtml($_POST['body'] ?? ''));
        $_SESSION['flash']['success'][] = 'Comentário publicado.';
        Response::back();
        break;
    case 'react':
        $postModel->react((int)$_POST['post_id'], Auth::user()['id'], $_POST['reaction'] ?? 'amen');
        Response::back();
        break;
    default:
        Response::redirect('/feed');
}
