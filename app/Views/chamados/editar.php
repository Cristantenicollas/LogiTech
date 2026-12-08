<?php use App\Core\View; ?>
<h2>Editar chamado #<?= (int) $chamado['id'] ?></h2>

<?php View::partial('alertas', ['mensagem' => $mensagem ?? null, 'erros' => $erros ?? []]); ?>

<form method="POST" action="?url=chamado/atualizar">
    <?= View::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">

    <label for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" maxlength="120" required
           value="<?= View::escapar($chamado['titulo']) ?>">

    <label for="descricao">Descrição</label>
    <textarea id="descricao" name="descricao" rows="5" required><?= View::escapar($chamado['descricao']) ?></textarea>

    <label for="prioridade">Prioridade</label>
    <select id="prioridade" name="prioridade">
        <?php foreach (\App\Models\Chamado::PRIORIDADES as $p): ?>
            <option value="<?= View::escapar($p) ?>"
                <?= $chamado['prioridade'] === $p ? 'selected' : '' ?>><?= View::escapar($p) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="status">Status</label>
    <select id="status" name="status">
        <?php foreach (\App\Models\Chamado::STATUS as $s): ?>
            <option value="<?= View::escapar($s) ?>"
                <?= $chamado['status'] === $s ? 'selected' : '' ?>><?= View::escapar($s) ?></option>
        <?php endforeach; ?>
    </select>

    <div class="botoes">
        <button type="submit">Atualizar</button>
        <a href="?url=chamado/listar">Cancelar</a>
    </div>
</form>
