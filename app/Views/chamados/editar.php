<?php
declare(strict_types=1);

use App\Core\View;

$chamado = isset($chamado) && is_array($chamado) ? $chamado : [];
$idChamado = (int) ($chamado['id'] ?? 0);
$tituloChamado = (string) ($chamado['titulo'] ?? '');
$prioridadeChamado = (string) ($chamado['prioridade'] ?? 'Media');
$statusChamado = (string) ($chamado['status'] ?? 'Aberto');
$descricaoChamado = (string) ($chamado['descricao'] ?? '');
?>
<h1>Editar Chamado Técnico #<?= $idChamado ?></h1>

<?php require __DIR__ . '/../partials/alertas.php'; ?>

<form action="?url=chamado/atualizar" method="POST">
    <?= View::csrfField() ?>
    <input type="hidden" name="id" value="<?= $idChamado ?>">

    <div class="form-group">
        <label for="titulo">Título do Problema:</label>
        <input
            type="text"
            id="titulo"
            name="titulo"
            required
            maxlength="120"
            value="<?= View::escapar($tituloChamado) ?>"
        >
    </div>

    <div class="form-group">
        <label for="prioridade">Nível de Prioridade:</label>
        <select id="prioridade" name="prioridade">
            <?php foreach (['Baixa', 'Media', 'Alta'] as $prio): ?>
                <option value="<?= View::escapar($prio) ?>" <?= $prioridadeChamado === $prio ? 'selected' : '' ?>>
                    <?= View::escapar($prio) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="status">Status do Atendimento:</label>
        <select id="status" name="status">
            <?php foreach (['Aberto', 'Em Andamento', 'Concluido'] as $st): ?>
                <option value="<?= View::escapar($st) ?>" <?= $statusChamado === $st ? 'selected' : '' ?>>
                    <?= View::escapar($st) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="descricao">Descrição Detalhada:</label>
        <textarea id="descricao" name="descricao" rows="5" required><?= View::escapar($descricaoChamado) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    <a href="?url=chamado/index" class="btn" style="background: #e2e8f0;">Cancelar</a>
</form>