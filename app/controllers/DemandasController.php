<?php
class DemandasController {
    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
    }

    public function listar(){
    $stmt = $this->pdo->query("
        SELECT d.*, u.nome as usuario 
        FROM demandas d 
        JOIN usuarios u ON d.usuario_id = u.id
        ORDER BY d.id DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function atualizarRetorno($id, $retorno){
    $stmt = $this->pdo->prepare("UPDATE demandas SET retorno = ? WHERE id = ?");
    return $stmt->execute([$retorno, $id]);
    }



    public function nova($usuario_id, $titulo, $descricao, $prioridade){
        $stmt = $this->pdo->prepare("
            INSERT INTO demandas (usuario_id, titulo, descricao, prioridade) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$usuario_id, $titulo, $descricao, $prioridade]);
        return $this->pdo->lastInsertId();
    }

    public function atualizarStatus($id, $novoStatus){
        $stmt = $this->pdo->prepare("
            UPDATE demandas 
            SET status = ? 
            WHERE id = ?
        ");
        return $stmt->execute([$novoStatus, $id]);
    }

    public function listarPorUsuario($usuarioId){
        $stmt = $this->pdo->prepare("
            SELECT d.*, u.nome as usuario 
            FROM demandas d
            JOIN usuarios u ON d.usuario_id = u.id
            WHERE d.usuario_id = ?
            ORDER BY d.criado_em DESC
        ");
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



}
