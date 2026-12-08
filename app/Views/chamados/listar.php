<?php
use App\Core\View;

$filtros = [
    ''             => 'Todos',
    'Aberto'       => 'Abertos',
    'Em Andamento' => 'Em Andamento',
    'Concluido'    => 'Concluídos',
];
$statusAtual = $statusAtual ?? '';
?>
<h2>Chamados</h2>

<?php View::partial('alertas', ['mensagem' => $mensagem ?? null, 'erros' => $erros ?? []]); ?>

<div class="filtros">
    <?php foreach ($filtros as $valor => $rotulo): ?>
        <?php $href = $valor === '' ? '?url=chamado/listar' : '?url=chamado/listar&status=' . urlencode($valor); ?>
        <a class="botao-filtro <?= $statusAtual === $valor ? 'ativo' : '' ?>"
           href="<?= View::escapar($href) ?>"><?= View::escapar($rotulo) ?></a>
    <?php endforeach; ?>
</div>

<?php if (empty($chamados)): ?>
    <p class="vazio">Nenhum chamado encontrado.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>#</th><th>Título</th><th>Prioridade</th><th>Status</th><th>Criado em</th><th>Ações</th></tr>
        </thead>
        <tbody>
        <?php foreach ($chamados as $c): ?>
            <tr>
                <td><?= (int) $c['id'] ?></td>
                <td><?= View::escapar($c['titulo']) ?></td>
                <td><?= View::escapar($c['prioridade']) ?></td>
                <td><?= View::escapar($c['status']) ?></td>
                <td><?= View::escapar($c['criado_em']) ?></td>
                <td class="acoes">
                    <a href="?url=chamado/editar/<?= (int) $c['id'] ?>">Editar</a>
                    <form method="POST" action="?url=chamado/excluir"
                          onsubmit="return confirm('Excluir este chamado?');">
                        <?= View::csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                        <button type="submit" class="perigo">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
