<?php 
declare(strict_types=1);

namespace App\Models;

use PDO;

class Chamado extends BaseModel{
    protected string $tabela = 'chamados';
    public const PRIORIDADES = ['Baixa', 'Media', 'Alta'];
    public const STATUS = ['Aberto', 'Em Andamento', 'Concluido'];
    
    //Busca todos os chamados
    public function listarTodos(?string $status = null): array{
        if ($status !== null && in_array($status, self::STATUS, true)) {
            $sql = "SELECT id, titulo, descricao, prioridade, status, criado_em
            FROM chamados WHERE status = :status ORDER BY id DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':status', $status, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll();
        }
        $sql = "SELECT id, titulo, descricao, prioridade, status, criado_em
        FROM chamados
        ORDER BY id DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    //Criar chamado
    public function criar(string $titulo, string $descricao, string $prioridade = 'Media'): bool{
        $sql = "INSERT INTO chamados(titulo, descricao, prioridade) VALUES (:titulo, :descricao, :prioridade)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':titulo',$titulo, PDO::PARAM_STR);
        $stmt->bindParam(':descricao',$descricao, PDO::PARAM_STR);
        $stmt->bindParam(':prioridade',$prioridade, PDO::PARAM_STR);

        return $stmt->execute();
    }

    //Criar chamado
    public function atualizar(string $id, string $titulo, string $descricao, string $prioridade, string $status): bool{
        $sql = "UPDATE chamados SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade, status = :status WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id, PDO::PARAM_INT);
        $stmt->bindParam(':titulo',$titulo, PDO::PARAM_STR);
        $stmt->bindParam(':descricao',$descricao, PDO::PARAM_STR);
        $stmt->bindParam(':prioridade',$prioridade, PDO::PARAM_STR);
        $stmt->bindParam(':status',$status, PDO::PARAM_STR);

        return $stmt->execute();
    }

    // Mantém o método exluir do BaseModel e disponibiliza a rota do AT04.
    public function excluir(int $id): bool{
        return $this->exluir($id);
    }

}
?>