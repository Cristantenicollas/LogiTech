<?php use App\Core\View; ?>
<?php $old = $old ?? []; ?>
<h2>Novo chamado</h2>

<?php View::partial('alertas', ['mensagem' => $mensagem ?? null, 'erros' => $erros ?? []]); ?>

<form method="POST" action="?url=chamado/salvar">
    <?= View::csrfField() ?>

    <label for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" maxlength="120" required
           value="<?= View::escapar($old['titulo'] ?? '') ?>">

    <label for="descricao">Descrição</label>
    <textarea id="descricao" name="descricao" rows="5" required><?= View::escapar($old['descricao'] ?? '') ?></textarea>

    <label for="prioridade">Prioridade</label>
    <select id="prioridade" name="prioridade">
        <?php foreach (\App\Models\Chamado::PRIORIDADES as $p): ?>
            <option value="<?= View::escapar($p) ?>"
                <?= ($old['prioridade'] ?? 'Media') === $p ? 'selected' : '' ?>><?= View::escapar($p) ?></option>
        <?php endforeach; ?>
    </select>

    <div class="botoes">
        <button type="submit">Salvar</button>
        <a href="?url=chamado/listar">Cancelar</a>
    </div>
</form>
