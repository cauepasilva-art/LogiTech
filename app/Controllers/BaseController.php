<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Views\View;

abstract class BaseController
{
    protected function render(string $view, array $dados = []): void
    {
        View::render($view, $dados);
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

    protected function validarCsrf(): void
    {
        $tokenEnviado = $_POST['csrf_token'] ?? '';
        $tokenSessao = $_SESSION['csrf_token'] ?? '';

        if (empty($tokenEnviado) || empty($tokenSessao) || !hash_equals($tokenSessao, $tokenEnviado)) {
            http_response_code(403);
            exit('Erro 403: Falha na validação de segurança (Token CSRF inválido ou expirado).');
        }
    }
}