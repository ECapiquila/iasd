<?php
require __DIR__ . '/../autoload.php';

use PDO;
use PDOException;

$step = $_GET['step'] ?? 'welcome';
$error = null;

switch ($step) {
    case 'welcome':
        include __DIR__ . '/views/welcome.php';
        break;
    case 'requirements':
        $requirements = [
            'PHP >= 8.0' => version_compare(PHP_VERSION, '8.0.0', '>='),
            'Extensão PDO MySQL' => extension_loaded('pdo_mysql'),
            'Extensão intl' => extension_loaded('intl'),
            'Permissão de escrita em /logs' => is_writable(__DIR__ . '/../logs'),
            'Permissão de escrita em /public/uploads' => is_writable(__DIR__ . '/../public/uploads'),
        ];
        include __DIR__ . '/views/requirements.php';
        break;
    case 'configure':
        include __DIR__ . '/views/configure.php';
        break;
    case 'run':
        $host = $_POST['db_host'];
        $port = $_POST['db_port'];
        $database = $_POST['db_database'];
        $username = $_POST['db_username'];
        $password = $_POST['db_password'];

        try {
            $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $username, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `{$database}`");
            $schema = file_get_contents(__DIR__ . '/schema.sql');
            $pdo->exec($schema);
            $seeds = file_get_contents(__DIR__ . '/seeds.sql');
            $pdo->exec($seeds);

            $env = require __DIR__ . '/../.env.php';
            $env['DB_HOST'] = $host;
            $env['DB_PORT'] = $port;
            $env['DB_DATABASE'] = $database;
            $env['DB_USERNAME'] = $username;
            $env['DB_PASSWORD'] = $password;
            $env['APP_INSTALLED'] = true;
            file_put_contents(__DIR__ . '/../.env.php', '<?php return ' . var_export($env, true) . ';');

            header('Location: index.php?step=finished');
            exit;
        } catch (PDOException $e) {
            $error = $e->getMessage();
            include __DIR__ . '/views/configure.php';
        }
        break;
    case 'finished':
        include __DIR__ . '/views/finished.php';
        break;
    default:
        include __DIR__ . '/views/welcome.php';
}
