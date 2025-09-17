<?php
require_once __DIR__ . "/database.php";
require_once __DIR__ . "/../controllers/UsuariosController.php";

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cpf = $_POST['cpf'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $usuariosCtrl = new UsuariosController($pdo);
    $usuario = $usuariosCtrl->buscarPorCpf($cpf);

   if ($usuario && $senha === $usuario['senha']) {

        // Login bem-sucedido
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['perfil'] = $usuario['perfil'];

        header("Location: ../../dashboard.php");

        exit;
    } else {
        // Erro no login
        $_SESSION['erro_login'] = "CPF ou senha inválidos!";
        header("Location: ../../public/views/login.php");

        exit;
    }
}
