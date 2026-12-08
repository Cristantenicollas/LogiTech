<?php use App\Core\View; ?>
<h2>Erro <?= (int) $codigo ?></h2>
<p><?= View::escapar($texto) ?></p>
<p><a href="?url=chamado/listar">Voltar para a listagem</a></p>
