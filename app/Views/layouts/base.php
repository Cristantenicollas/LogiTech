<?php use App\Core\View; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::escapar($titulo ?? 'LogiTech Sistemas') ?> · LogiTech Sistemas</title>
    <link rel="stylesheet" href="<?= View::escapar(rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/')) ?>/css/style.css">
</head>
<body>
    <header class="topo">
        <h1>LogiTech Sistemas</h1>
        <nav>
            <a href="?url=chamado/listar">Chamados</a>
            <a href="?url=chamado/criar">Novo chamado</a>
        </nav>
    </header>
    <main class="conteudo">
        <?= $conteudo ?>
    </main>
</body>
</html>
