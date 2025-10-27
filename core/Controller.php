<?php

namespace Core;

class Controller
{
    protected array $data = [];

    public function view(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../app/views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            throw new \RuntimeException('View não encontrada: ' . $view);
        }
        include __DIR__ . '/../app/views/partials/header.php';
        include __DIR__ . '/../app/views/partials/navbar.php';
        include __DIR__ . '/../app/views/partials/alerts.php';
        include $viewFile;
        include __DIR__ . '/../app/views/partials/footer.php';
    }

    public function json($payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
        exit;
    }
}
