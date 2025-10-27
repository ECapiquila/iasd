<?php
require __DIR__ . '/../autoload.php';

use Core\Router;
use Core\Auth;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\FeedController;
use App\Controllers\ProfileController;
use App\Controllers\GroupsController;
use App\Controllers\ChurchesController;
use App\Controllers\DonationsController;
use App\Controllers\WalletController;
use App\Controllers\LettersController;
use App\Controllers\StoriesController;
use App\Controllers\ReelsController;
use App\Controllers\SearchController;
use App\Controllers\AdminController;
use Core\Response;

$env = require __DIR__ . '/../.env.php';
$appConfig = require __DIR__ . '/../config/app.php';
if (!($env['APP_INSTALLED'] ?? false) && ($appConfig['installer_enabled'] ?? true)) {
    header('Location: /install/index.php');
    exit;
}

date_default_timezone_set($appConfig['timezone']);
setlocale(LC_ALL, 'pt_AO.utf8');

$router = new Router();

$router->add('GET', '/', [new HomeController(), 'index']);
$router->add('GET', '/auth/login', [new AuthController(), 'showLogin']);
$router->add('GET', '/auth/register', [new AuthController(), 'showRegister']);
$router->add('GET', '/auth/forgot', [new AuthController(), 'showForgot']);
$router->add('GET', '/feed', [new FeedController(), 'index']);
$router->add('GET', '/profile/{id}', function ($id) {
    (new ProfileController())->show((int)$id);
});
$router->add('POST', '/profile/{id}/gift', function ($id) {
    (new ProfileController())->gift((int)$id);
});
$router->add('GET', '/groups', [new GroupsController(), 'index']);
$router->add('GET', '/churches', [new ChurchesController(), 'index']);
$router->add('GET', '/donations', [new DonationsController(), 'index']);
$router->add('GET', '/wallet', [new WalletController(), 'index']);
$router->add('GET', '/letters', [new LettersController(), 'index']);
$router->add('GET', '/stories', [new StoriesController(), 'index']);
$router->add('GET', '/reels', [new ReelsController(), 'index']);
$router->add('GET', '/search', [new SearchController(), 'index']);
$router->add('GET', '/admin', [new AdminController(), 'dashboard']);
$router->add('GET', '/admin/audit', [new AdminController(), 'audit']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
