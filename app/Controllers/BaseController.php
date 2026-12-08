<?php
declare(strict_types=1);

namespace App\Controllers;

use RuntimeException;

abstract class BaseController
{
    protected function render(string $view, array $dados = []): void
    {
        $caminhoView = __DIR__ . '/../Views/' . ltrim($view, '/') . '.php';

        if (!file_exists($caminhoView)) {
            throw new RuntimeException("View não encontrada: {$view}");
        }

        extract($dados, EXTR_SKIP);
        require $caminhoView;
    }

    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    protected function redirecionar(string $url): void
    {
        $this->redirect($url);
    }

    protected function jsonResponse(array $dados, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}