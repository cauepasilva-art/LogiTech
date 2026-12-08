<?php
declare(strict_types=1);

use App\Views\View;

// ALTERAÇÃO: Garante que $chamado seja tratado como array com valores padrão seguros
// caso venha nulo ou incompleto, evitando erro ao acessar índices como $chamado['id'].
/** @var array<string, mixed> $chamado */
$chamado = isset($chamado) && is_array($chamado) ? $chamado : [];
$idChamado = (int) ($chamado['id'] ?? 0);
$tituloChamado = (string) ($chamado['titulo'] ?? '');
$prioridadeChamado = (string) ($chamado['prioridade'] ?? 'Media');
$statusChamado = (string) ($chamado['status'] ?? 'Aberto');
$descricaoChamado = (string) ($chamado['descricao'] ?? '');
?>
<!-- ALTERAÇÃO: Usa a variável normalizada $idChamado em vez de acessar diretamente $chamado['id'] -->
<h1>Editar Chamado Técnico #<?= $idChamado ?></h1>

<!-- ALTERAÇÃO: Mantém a inclusão do partial de alertas; confirme que o arquivo na pasta partials
     se chame alertas.php (no seu explorador aparecia alerta.php no singular) -->
<?php require __DIR__ . '/../partials/alertas.php'; ?>

<form action="?url=chamado/atualizar" method="POST">
    <?= View::csrfField() ?>
    <!-- ALTERAÇÃO: Usa $idChamado já convertido para inteiro com fallback seguro -->
    <input type="hidden" name="id" value="<?= $idChamado ?>">

    <div class="form-group">
        <label for="titulo">Título do Problema:</label>
        <!-- ALTERAÇÃO: Escapa $tituloChamado já tratado com fallback para string -->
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
        <!-- ALTERAÇÃO: Compara com $prioridadeChamado e escapa atributos/opções -->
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
        <!-- ALTERAÇÃO: Compara com $statusChamado e escapa atributos/opções -->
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
        <!-- ALTERAÇÃO: Escapa $descricaoChamado já tratado com fallback para string -->
        <textarea id="descricao" name="descricao" rows="5" required><?= View::escapar($descricaoChamado) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    <a href="?url=chamado/index" class="btn" style="background: #e2e8f0;">Cancelar</a>
</form>