<?php
declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;
use PDO;

class Chamado extends BaseModel
{
    protected string $tabela = 'chamados';

    private const STATUS_PERMITIDOS = [
        'Aberto',
        'Em Andamento',
        'Concluido',
    ];

    public function listarTodos(): array
    {
        $sql = "SELECT c.id, c.titulo, c.descricao, c.prioridade, c.status, c.tecnico_id,
                       t.nome AS tecnico_nome, t.especialidade AS tecnico_especialidade
                FROM {$this->tabela} c
                LEFT JOIN tecnicos t ON c.tecnico_id = t.id
                ORDER BY c.id DESC";
        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    public function listarPorStatus(string $status): array
    {
        if (!in_array($status, self::STATUS_PERMITIDOS, true)) {
            throw new InvalidArgumentException("Status inválido: {$status}");
        }

        $sql = "SELECT c.id, c.titulo, c.descricao, c.prioridade, c.status, c.tecnico_id,
                       t.nome AS tecnico_nome
                FROM {$this->tabela} c
                LEFT JOIN tecnicos t ON c.tecnico_id = t.id
                WHERE c.status = :status
                ORDER BY c.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function criar(
        string $titulo,
        string $descricao,
        string $prioridade = 'Media',
        ?int $tecnicoId = null
    ): bool {
        $sql = "INSERT INTO {$this->tabela} (titulo, descricao, prioridade, status, tecnico_id)
                VALUES (:titulo, :descricao, :prioridade, 'Aberto', :tecnico_id)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':prioridade', $prioridade, PDO::PARAM_STR);
        $stmt->bindValue(
            ':tecnico_id',
            $tecnicoId,
            $tecnicoId === null ? PDO::PARAM_NULL : PDO::PARAM_INT
        );

        return $stmt->execute();
    }

    public function atualizar(
        int $id,
        string $titulo,
        string $descricao,
        string $prioridade,
        string $status,
        ?int $tecnicoId = null
    ): bool {
        $sql = "UPDATE {$this->tabela}
                SET titulo = :titulo,
                    descricao = :descricao,
                    prioridade = :prioridade,
                    status = :status,
                    tecnico_id = :tecnico_id
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':prioridade', $prioridade, PDO::PARAM_STR);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(
            ':tecnico_id',
            $tecnicoId,
            $tecnicoId === null ? PDO::PARAM_NULL : PDO::PARAM_INT
        );

        return $stmt->execute();
    }
}