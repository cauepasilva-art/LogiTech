<?php
declare(strict_types=1);

use App\Views\View;
?>
<h1>Chamados Técnicos</h1>

<?php require __DIR__ . '/../partials/alertas.php'; ?>

<div style="margin: 1rem 0; display: flex; gap: 0.5rem;">
    <a href="?url=chamado/index" class="btn" style="background:#e2e8f0;">Todos</a>
    <a href="?url=chamado/index&status=Aberto" class="btn" style="background:#e2e8f0;">Abertos</a>
    <a href="?url=chamado/index&status=Em%20Andamento" class="btn" style="background:#e2e8f0;">Em Andamento</a>
    <a href="?url=chamado/index&status=Concluido" class="btn" style="background:#e2e8f0;">Concluídos</a>
    <a href="?url=chamado/criar" class="btn" style="background:#e2e8f0;">+ Novo Chamado</a>
</div>

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Status</th>
            <th>Prioridade</th>
            <th>Técnico</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($chamados)): ?>
            <?php foreach ($chamados as $chamado): ?>
                <tr>
                    <td><?= (int) $chamado['id'] ?></td>
                    <td><?= View::escapar($chamado['titulo'] ?? '') ?></td>
                    <td><?= View::escapar($chamado['status'] ?? '') ?></td>
                    <td><?= View::escapar($chamado['prioridade'] ?? '') ?></td>
                    <td><?= View::escapar($chamado['tecnico_nome'] ?? 'Sem técnico') ?></td>
                    <td>
                        <a href="?url=chamado/editar/<?= (int) $chamado['id'] ?>">Editar</a>
                        <form action="?url=chamado/excluir" method="POST" style="display:inline;">
                            <?= View::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">Nenhum chamado encontrado.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>