<?php

namespace App\Controllers;

abstract class Controller
{

    protected function render(string $vue, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $vue . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function estConnecte(): bool
    {
        return isset($_SESSION['user_id']);
    }

    protected function exigerConnexion(): void
    {
        if (!$this->estConnecte()) {
            $_SESSION['message'] = ['danger' => 'Veuillez vous connecter.'];
            $this->redirect('index.php?c=Auth&a=login');
        }
    }

    protected function lireJson(): array
    {
        $data = json_decode(file_get_contents('php://input'), true);
        return is_array($data) ? $data : [];
    }
}
