<?php
require __DIR__ . '/../autoload.php';

use Core\Auth;
use Core\Security;
use Core\Response;
use App\Models\Wallet;
use App\Models\PayoutRequest;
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
$walletModel = new Wallet();
$payoutModel = new PayoutRequest();
$audit = new AuditLog();

switch ($action) {
    case 'gift':
        $walletModel->transfer(Auth::user()['id'], (int)$_POST['to_user_id'], (float)$_POST['amount'], 'gift');
        $_SESSION['flash']['success'][] = 'Presente enviado!';
        Response::back();
        break;
    case 'payout_request':
        $payoutModel->create(Auth::user()['id'], (float)$_POST['amount'], ['details' => $_POST['bank_data']]);
        $audit->log(Auth::user()['id'], 'payout_request', 'wallet', Auth::user()['id'], ['amount' => $_POST['amount']]);
        $_SESSION['flash']['success'][] = 'Pedido de saque enviado.';
        Response::redirect('/wallet');
        break;
    default:
        Response::redirect('/wallet');
}
