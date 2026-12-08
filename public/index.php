<?php 
declare(strict_types=1);

//Carrega o autoload PSR-4 gerado pelo composer
$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if(!file_exists($autoloadPath)){
    http_response_code(500);
    exit('Erro: execute "composer dump-autoload" para gerar o autoload');
}

require_once $autoloadPath;

// Sessão necessária para o token CSRF e para as mensagens flash
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

if(isset($_GET['url']) && $_GET['url'] !== ''){
    $url = (string) $_GET['url'];
} else {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    //Remove a pasta base do projeto (ex.: /LogiTech/public)
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $base = rtrim(dirname($script), '/');
    if($base !== '' && $base !== '.' && $base !== '/' && str_starts_with($uri, $base)){
        $uri = substr($uri, strlen($base));
    }

    $url = trim($uri, '/');

    //Remove "index.php" quando ele aparece no caminho
    if($url === 'index.php' || str_starts_with($url, 'index.php/')){
        $url = trim(substr($url, strlen('index.php')), '/');
    }

    if($url === ''){
        $url = 'chamado/index';
    }
}
$segmentos = explode('/', trim($url, '/'));
//Encontra o nome do controller
$controllerNome = ucfirst($segmentos[0]) . 'Controller';

//Encontra o método
$metodo = $segmentos[1] ?? 'index';

//Encontra o Parâmetro
$parametros = array_slice($segmentos, 2);

//Encontrar o arquivo
$caminhoArquivo = "App\\Controllers\\{$controllerNome}";

//Valida os controller, método e parâmetro

    if(class_exists($caminhoArquivo)){
        $controller = new $caminhoArquivo();
        if(method_exists($controller, $metodo) && is_callable([$controller, $metodo])){
            call_user_func_array([$controller, $metodo], $parametros);
        } else {
            http_response_code(404);
            $metodo = htmlspecialchars($metodo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            echo "<h1>Erro 404</h1><p>Ação {$metodo} não encontrado no controller</p>";
        }
    } else {
        http_response_code(500);
        $controllerNome = htmlspecialchars($controllerNome, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo "<h1>Erro 500</h1><p>Classe {$controllerNome} mal configurado</p>"; 
    }

?>