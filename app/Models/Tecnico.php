<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class Tecnico extends BaseModel
{
    protected string $tabela = 'tecnicos';

    public function listarAtivos(): array
    {
        $sql = "SELECT id, nome, especialidade, ativo
                FROM {$this->tabela}
                WHERE ativo = TRUE
                ORDER BY nome ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function criar(string $nome, string $especialidade): bool
    {
        $ativo = true;

        $sql = "INSERT INTO {$this->tabela} (nome, especialidade, ativo)
                VALUES (:nome, :especialidade, :ativo)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindValue(':especialidade', $especialidade, PDO::PARAM_STR);
        $stmt->bindValue(':ativo', $ativo, PDO::PARAM_BOOL);

        return $stmt->execute();
    }
}