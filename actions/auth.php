<?php
require __DIR__ . '/../autoload.php';

use Core\Auth;
use Core\Response;
use Core\Security;
use Core\Validator;
use App\Models\User;
use App\Models\Profile;
use App\Models\Notification;

$security = require __DIR__ . '/../config/security.php';
Auth::startSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::redirect('/');
}

if (!Security::validateCsrf($_POST[$security['csrf_token_name']] ?? '')) {
    $_SESSION['flash']['danger'][] = 'Token CSRF inválido.';
    Response::back();
}

action_dispatch($_POST['action'] ?? '');

function action_dispatch(string $action): void
{
    switch ($action) {
        case 'login':
            handle_login();
            break;
        case 'register':
            handle_register();
            break;
        case 'logout':
            Auth::logout();
            $_SESSION['flash']['success'][] = 'Sessão terminada com sucesso.';
            Response::redirect('/');
            break;
        case 'forgot':
            handle_forgot();
            break;
        default:
            Response::redirect('/');
    }
}

function handle_login(): void
{
    if (Auth::attempt($_POST['email'] ?? '', $_POST['password'] ?? '')) {
        $_SESSION['flash']['success'][] = 'Bem-vindo de volta!';
        Response::redirect('/feed');
    }
    $_SESSION['flash']['danger'][] = 'Credenciais inválidas.';
    Response::back();
}

function handle_register(): void
{
    $validator = new Validator();
    $validator->required('name', $_POST['name'] ?? '', 'Nome é obrigatório.');
    $validator->required('email', $_POST['email'] ?? '', 'E-mail é obrigatório.');
    $validator->email('email', $_POST['email'] ?? '', 'E-mail inválido.');
    $validator->required('password', $_POST['password'] ?? '', 'Senha é obrigatória.');
    $validator->confirmed('password', $_POST['password'] ?? '', $_POST['password_confirmation'] ?? '', 'Confirmação inválida.');

    if ($validator->hasErrors()) {
        $_SESSION['flash']['danger'] = array_merge(...array_values($validator->errors()));
        Response::back();
    }

    $userModel = new User();
    if ($userModel->findByEmail($_POST['email'])) {
        $_SESSION['flash']['danger'][] = 'E-mail já cadastrado.';
        Response::back();
    }

    $userId = $userModel->create([
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
    ]);

    (new Profile())->createDefault($userId);

    $_SESSION['flash']['success'][] = 'Conta criada. Faça login para continuar.';
    Response::redirect('/auth/login');
}

function handle_forgot(): void
{
    $email = $_POST['email'] ?? '';
    if (empty($email)) {
        $_SESSION['flash']['danger'][] = 'Informe o e-mail.';
        Response::back();
    }
    $notification = new Notification();
    $notification->forUser(1); // placeholder for lógica real
    $_SESSION['flash']['info'][] = 'Se o e-mail existir, enviaremos instruções.';
    Response::redirect('/auth/login');
}
