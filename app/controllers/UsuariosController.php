<?php
class UsuariosController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Buscar usuário pelo CPF
     */
    public function buscarPorCpf($cpf) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE cpf = ? LIMIT 1");
        $stmt->execute([$cpf]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Criar novo usuário (opcional, útil para cadastro)
     */
    public function criar($nome, $cpf, $senha, $perfil = 'usuario') {
        $hash = password_hash($senha, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare("INSERT INTO usuarios (nome, cpf, senha, perfil) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$nome, $cpf, $hash, $perfil]);
    }

    /**
     * Listar todos os usuários (opcional, para administração)
     */
    public function listar() {
        $stmt = $this->pdo->query("SELECT id, nome, cpf, perfil FROM usuarios ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
