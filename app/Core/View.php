<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class View
{
    private const PASTA_VIEWS = __DIR__ . '/../Views/';

    /**
     * Renderiza uma view dentro do layout base.
     * Ex.: View::render('chamados/editar', ['chamado' => $c, 'titulo' => 'Editar']);
     */
    public static function render(string $view, array $dados = [], string $layout = 'layouts/base'): void
    {
        $conteudo = self::capturar($view, $dados);
        echo self::capturar($layout, $dados + ['conteudo' => $conteudo]);
    }

    /** Renderiza um partial (trecho reutilizável) sem layout. */
    public static function partial(string $partial, array $dados = []): void
    {
        echo self::capturar('partials/' . $partial, $dados);
    }

    /** Escapa dados para saída em HTML (proteção contra XSS). */
    public static function escapar(mixed $valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** Token CSRF da sessão (gerado uma única vez por sessão). */
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /** Campo hidden pronto para colocar em qualquer formulário POST. */
    public static function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="'
            . self::escapar(self::csrfToken()) . '">';
    }

    /** Compara o token recebido com o da sessão em tempo constante. */
    public static function csrfValido(?string $token): bool
    {
        $esperado = $_SESSION['csrf_token'] ?? '';
        return is_string($esperado) && $esperado !== '' && $token !== null
            && hash_equals($esperado, $token);
    }

    private static function capturar(string $nome, array $dados): string
    {
        $arquivo = self::PASTA_VIEWS . $nome . '.php';
        if (!is_file($arquivo)) {
            throw new RuntimeException("View não encontrada: {$nome}");
        }

        extract($dados, EXTR_SKIP);
        ob_start();
        require $arquivo;
        return (string) ob_get_clean();
    }
}
