<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;
use InvalidArgumentException;

class ChamadoController
{
    public function index(): void
    {
        echo "<h2>LogiTech Sistemas - Listagem de Chamados</h2>";
        echo "<p>Rota padrão acionada com sucesso via Controller!</p>";
    }

    public function listar(): void
    {
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarTodos();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function filtrar(string $status = 'Aberto'): void
    {
        $statusDecodificado = rawurldecode($status);
        header('Content-Type: application/json; charset=utf-8');

        try {
            $chamadoModel = new Chamado();
            $chamados = $chamadoModel->listarPorStatus($statusDecodificado);
            echo json_encode($chamados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo json_encode(
                ['erro' => $e->getMessage()],
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            );
        }
    }

    public function criar(): void
    {
        echo "<h2>LogiTech Sistemas - Formulário de Novo Chamado</h2>";
    }

    public function exibir(string $id = '0'): void
    {
        echo "<h2>Detalhes do Chamado Técnico #{$id}</h2>";
    }
}