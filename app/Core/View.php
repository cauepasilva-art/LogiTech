<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class View
{
    public static function escapar(mixed $valor): string
    {
        return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string
    {
        $token = self::escapar(self::csrfToken());

        return "<input type=\"hidden\" name=\"csrf_token\" value=\"{$token}\">";
    }

    public static function render(string $view, array $dados = []): void
    {
        $caminhoView = __DIR__ . '/../Views/' . ltrim($view, '/') . '.php';

        if (!file_exists($caminhoView)) {
            throw new RuntimeException("View não encontrada: {$view}");
        }

        extract($dados, EXTR_SKIP);
        require $caminhoView;
    }
}