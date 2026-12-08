<?php
declare(strict_types=1);

use App\Views\View;
?>
<?php if (!empty($mensagem)): ?>
    <div class="alert-success"><?= View::escapar($mensagem) ?></div>
<?php endif; ?>

<?php if (!empty($erros) && is_array($erros)): ?>
    <div class="alert-error">
        <ul style="margin: 0; padding-left: 1.2rem;">
            <?php foreach ($erros as $erro): ?>
                <li><?= View::escapar($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>