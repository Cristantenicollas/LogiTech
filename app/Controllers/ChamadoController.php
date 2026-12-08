<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Chamado;

class ChamadoController
{
    // Rota: ?url=chamado/index  -> redireciona para a listagem
    public function index(): void
    {
        $this->redirecionar('chamado/listar');
    }

    // Rota: ?url=chamado/listar[&status=Aberto|Em Andamento|Concluido]
    public function listar(): void
    {
        $status = (string) ($_GET['status'] ?? '');
        if (!in_array($status, Chamado::STATUS, true)) {
            $status = '';
        }

        $chamados = (new Chamado())->listarTodos($status !== '' ? $status : null);

        View::render('chamados/listar', [
            'titulo'      => 'Chamados',
            'chamados'    => $chamados,
            'statusAtual' => $status,
            'mensagem'    => $this->pegarFlash('mensagem'),
            'erros'       => $this->pegarFlash('erros') ?? [],
        ]);
    }

    // Rota: ?url=chamado/criar (GET) -> formulário
    public function criar(): void
    {
        View::render('chamados/criar', [
            'titulo'   => 'Novo chamado',
            'old'      => [],
            'mensagem' => $this->pegarFlash('mensagem'),
            'erros'    => $this->pegarFlash('erros') ?? [],
        ]);
    }

    // Rota: ?url=chamado/salvar (POST)
    public function salvar(): void
    {
        $this->exigirPost();
        $this->validarCsrf();

        $dados = $this->lerDados();
        $erros = $this->validar($dados, false);

        if ($erros !== []) {
            http_response_code(422);
            View::render('chamados/criar', [
                'titulo' => 'Novo chamado',
                'old'    => $dados,
                'erros'  => $erros,
            ]);
            return;
        }

        (new Chamado())->criar($dados['titulo'], $dados['descricao'], $dados['prioridade']);

        // Post-Redirect-Get: evita duplicar o registro ao atualizar a página
        $this->flash('mensagem', 'Chamado criado com sucesso!');
        $this->redirecionar('chamado/listar');
    }

    // Rota: ?url=chamado/editar/5 (GET)
    public function editar(string $id = '0'): void
    {
        $chamado = (new Chamado())->buscarPorId((int) $id);
        if ($chamado === null) {
            $this->erro(404, 'Chamado não encontrado.');
            return;
        }

        View::render('chamados/editar', [
            'titulo'   => 'Editar chamado',
            'chamado'  => $chamado,
            'mensagem' => $this->pegarFlash('mensagem'),
            'erros'    => $this->pegarFlash('erros') ?? [],
        ]);
    }

    // Rota: ?url=chamado/atualizar (POST)
    public function atualizar(): void
    {
        $this->exigirPost();
        $this->validarCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $model = new Chamado();
        $chamado = $model->buscarPorId($id);
        if ($chamado === null) {
            $this->erro(404, 'Chamado não encontrado.');
            return;
        }

        $dados = $this->lerDados();
        $erros = $this->validar($dados, true);

        if ($erros !== []) {
            http_response_code(422);
            View::render('chamados/editar', [
                'titulo'  => 'Editar chamado',
                'chamado' => array_merge($chamado, $dados),
                'erros'   => $erros,
            ]);
            return;
        }

        $model->atualizar((string) $id, $dados['titulo'], $dados['descricao'], $dados['prioridade'], $dados['status']);

        $this->flash('mensagem', 'Chamado atualizado com sucesso!');
        $this->redirecionar('chamado/listar');
    }

    // Rota: ?url=chamado/excluir (POST)
    public function excluir(): void
    {
        $this->exigirPost();
        $this->validarCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $model = new Chamado();
        if ($model->buscarPorId($id) === null) {
            $this->erro(404, 'Chamado não encontrado.');
            return;
        }

        $model->excluir($id);
        $this->flash('mensagem', 'Chamado excluído com sucesso!');
        $this->redirecionar('chamado/listar');
    }

    // Rota: ?url=chamado/exibir/5
    public function exibir(string $id = '0'): void
    {
        $this->redirecionar('chamado/editar/' . (int) $id);
    }

    // Listagem em JSON que já existia no LogiTech.
    public function listarJson(): void{
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT |JSON_UNESCAPED_UNICODE);
    }

    /* ----------------------------- auxiliares ----------------------------- */

    /** Lê e normaliza os campos do formulário. */
    private function lerDados(): array
    {
        return [
            'titulo'     => trim((string) ($_POST['titulo'] ?? '')),
            'descricao'  => trim((string) ($_POST['descricao'] ?? '')),
            'prioridade' => (string) ($_POST['prioridade'] ?? 'Media'),
            'status'     => (string) ($_POST['status'] ?? 'Aberto'),
        ];
    }

    /** Validação no servidor. Retorna a lista de erros (vazia = ok). */
    private function validar(array $d, bool $validarStatus): array
    {
        $erros = [];
        if ($d['titulo'] === '') {
            $erros[] = 'O título é obrigatório.';
        } elseif (preg_match_all('/./su', $d['titulo']) > 120) {
            $erros[] = 'O título deve ter no máximo 120 caracteres.';
        }
        if ($d['descricao'] === '') {
            $erros[] = 'A descrição é obrigatória.';
        }
        if (!in_array($d['prioridade'], Chamado::PRIORIDADES, true)) {
            $erros[] = 'Prioridade inválida.';
        }
        if ($validarStatus && !in_array($d['status'], Chamado::STATUS, true)) {
            $erros[] = 'Status inválido.';
        }
        return $erros;
    }

    /** Só aceita POST; caso contrário responde 405. */
    private function exigirPost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Allow: POST');
            $this->erro(405, 'Método não permitido. Use POST.');
            exit;
        }
    }

    /** Proteção CSRF: token inválido => 403 Forbidden, sem tocar no banco. */
    private function validarCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? null;
        if (!View::csrfValido(is_string($token) ? $token : null)) {
            $this->erro(403, 'Token CSRF inválido ou ausente. Recarregue a página e tente de novo.');
            exit;
        }
    }

    private function erro(int $codigo, string $texto): void
    {
        http_response_code($codigo);
        View::render('erro', ['titulo' => "Erro {$codigo}", 'codigo' => $codigo, 'texto' => $texto]);
    }

    private function redirecionar(string $rota): void
    {
        header('Location: ?url=' . $rota, true, 303);
        exit;
    }

    private function flash(string $chave, mixed $valor): void
    {
        $_SESSION['flash'][$chave] = $valor;
    }

    private function pegarFlash(string $chave): mixed
    {
        $valor = $_SESSION['flash'][$chave] ?? null;
        unset($_SESSION['flash'][$chave]);
        return $valor;
    }
}
