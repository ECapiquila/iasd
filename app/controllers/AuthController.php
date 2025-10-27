<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Validator;
use Core\Response;
use Core\Security;
use App\Models\User;
use App\Models\Profile;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->view('auth/login');
    }

    public function showRegister(): void
    {
        $this->view('auth/register');
    }

    public function showForgot(): void
    {
        $this->view('auth/forgot');
    }

    public function register(): void
    {
        Security::csrfToken();
        $validator = new Validator();
        $validator->required('name', $_POST['name'] ?? '', 'Nome é obrigatório.');
        $validator->required('email', $_POST['email'] ?? '', 'E-mail é obrigatório.');
        $validator->email('email', $_POST['email'] ?? '', 'E-mail inválido.');
        $validator->required('password', $_POST['password'] ?? '', 'Senha é obrigatória.');
        $validator->min('password', $_POST['password'] ?? '', 6, 'Senha deve ter no mínimo 6 caracteres.');
        $validator->confirmed('password', $_POST['password'] ?? '', $_POST['password_confirmation'] ?? '', 'Confirmação não coincide.');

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

        $profileModel = new Profile();
        $profileModel->createDefault($userId);

        $_SESSION['flash']['success'][] = 'Conta criada com sucesso! Já pode iniciar sessão.';
        Response::redirect('/auth/login');
    }

    public function login(): void
    {
        Security::csrfToken();
        $security = require __DIR__ . '/../../config/security.php';
        if ($security['rate_limit']['enabled']) {
            $key = 'login_' . ($_SERVER['REMOTE_ADDR'] ?? 'cli');
            if (!Security::rateLimit($key, $security['rate_limit']['attempts'], $security['rate_limit']['decay'])) {
                $_SESSION['flash']['danger'][] = 'Muitas tentativas. Aguarde um pouco.';
                Response::back();
            }
        }

        if (Auth::attempt($_POST['email'] ?? '', $_POST['password'] ?? '')) {
            $_SESSION['flash']['success'][] = 'Bem-vindo de volta!';
            Response::redirect('/feed');
        }

        $_SESSION['flash']['danger'][] = 'Credenciais inválidas.';
        Response::back();
    }

    public function logout(): void
    {
        Auth::logout();
        $_SESSION['flash']['success'][] = 'Sessão terminada.';
        Response::redirect('/');
    }
}
