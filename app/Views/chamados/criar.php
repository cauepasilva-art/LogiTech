<?php
declare(strict_types=1);

use App\Views\View;
?>
<h1>Novo Chamado Técnico</h1>

<?php require __DIR__ . '/../partials/alertas.php'; ?>

<form action="?url=chamado/salvar" method="POST">
    <?= View::csrfField() ?>

    <div class="form-group">
        <label for="titulo">Título do Problema:</label>
        <input type="text" id="titulo" name="titulo" required maxlength="120">
    </div>

    <div class="form-group">
        <label for="prioridade">Nível de Prioridade:</label>
        <select id="prioridade" name="prioridade">
            <?php foreach (['Baixa', 'Media', 'Alta'] as $prio): ?>
                <option value="<?= View::escapar($prio) ?>">
                    <?= View::escapar($prio) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="descricao">Descrição Detalhada:</label>
        <textarea id="descricao" name="descricao" rows="5" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Salvar Chamado</button>
    <a href="?url=chamado/index" class="btn" style="background: #e2e8f0;">Cancelar</a>
</form>