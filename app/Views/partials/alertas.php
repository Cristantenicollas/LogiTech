<?php use App\Core\View; ?>
<?php if (!empty($mensagem)): ?>
    <div class="alerta sucesso" role="status"><?= View::escapar($mensagem) ?></div>
<?php endif; ?>

<?php if (!empty($erros)): ?>
    <div class="alerta erro" role="alert">
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= View::escapar($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
