<?php
require __DIR__ . '/../autoload.php';

use Core\Auth;
use Core\Response;

Auth::startSession();
if (!Auth::check() || Auth::user()['role'] !== 'admin') {
    Response::redirect('/auth/login');
}

$view = $_GET['view'] ?? 'dashboard';
$controller = new App\Controllers\AdminController();

switch ($view) {
    case 'audit':
        $controller->audit();
        break;
    default:
        $controller->dashboard();
        break;
}
