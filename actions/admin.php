<?php
require __DIR__ . '/../autoload.php';

use Core\Auth;
use Core\Security;
use Core\Response;
use App\Models\AuditLog;
use App\Models\Plan;
use App\Models\Church;

Auth::startSession();
if (!Auth::check() || Auth::user()['role'] !== 'admin') {
    Response::redirect('/auth/login');
}

$action = $_REQUEST['action'] ?? '';
$audit = new AuditLog();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $security = require __DIR__ . '/../config/security.php';
    if (!Security::validateCsrf($_POST[$security['csrf_token_name']] ?? '')) {
        $_SESSION['flash']['danger'][] = 'Token inválido.';
        Response::back();
    }
}

switch ($action) {
    case 'create_plan':
        (new Plan())->create($_POST['name'], (float)$_POST['price'], $_POST['features'] ?? []);
        $audit->log(Auth::user()['id'], 'create_plan', 'plans', 0, ['name' => $_POST['name']]);
        $_SESSION['flash']['success'][] = 'Plano criado.';
        Response::back();
        break;
    case 'export_audit':
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="auditoria.csv"');
        $fh = fopen('php://output', 'w');
        fputcsv($fh, ['Data', 'Utilizador', 'Ação', 'Entidade', 'Detalhes']);
        foreach ((new AuditLog())->latest() as $log) {
            fputcsv($fh, [$log['created_at'], $log['name'], $log['action'], $log['entity'], $log['meta']]);
        }
        fclose($fh);
        exit;
    case 'create_church':
        (new Church())->create((int)$_POST['district_id'], $_POST['name'], $_POST['address']);
        $_SESSION['flash']['success'][] = 'Igreja adicionada.';
        Response::back();
        break;
    default:
        Response::redirect('/admin');
}
