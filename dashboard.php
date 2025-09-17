<?php
session_start();

// Inclui conexão e controller
require_once __DIR__ . "/app/config/database.php";
require_once __DIR__ . "/app/controllers/DemandasController.php";

// Verifica se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: public/login.php");
    exit;
}

// Instancia controller
$controller = new DemandasController($pdo);

// Se for síndico, lista tudo, senão apenas as do usuário
if ($_SESSION['perfil'] === 'sindico') {
    $demandas = $controller->listar();
} else {
    $demandas = $controller->listarPorUsuario($_SESSION['usuario_id']);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <header class="header">
        <h1>📊 Dashboard</h1>
        <nav>
            <span>Bem-vindo, <?= htmlspecialchars($_SESSION['nome']) ?> (<?= $_SESSION['perfil'] ?>)</span>
            <a href="public/logout.php" class="btn btn-danger">Sair</a>
        </nav>
    </header>

    <main class="container">
        <h2>Minhas Demandas</h2>
        <!-- ✅ adicionamos id para que script.js funcione -->
        <table id="tabelaDemandas" class="table">
           <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Descrição</th>
                <th>Status</th>
                <th>Prioridade</th>
                <th>Criado em</th>
                <th>Usuário</th>
                <th>Retorno</th>
                <?php if ($_SESSION['perfil'] === 'sindico'): ?>
                <th>Ações</th>
                <?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($demandas as $d): ?>
            <tr>
                <td><?= $d['id'] ?></td>
                <td><?= htmlspecialchars($d['titulo']) ?></td>
                <td><?= htmlspecialchars($d['descricao']) ?></td>
                <td><?= $d['status'] ?></td>
                <td><?= $d['prioridade'] ?></td>
                <td><?= $d['criado_em'] ?></td>
                <td><?= $d['usuario'] ?></td>
                <td><?= $d['retorno'] ?? '-' ?></td>

                <?php if ($_SESSION['perfil'] === 'sindico'): ?>
                <td>
                    <!-- ✅ textarea e botão já conectados ao script.js -->
                    <textarea class="retorno-input" data-id="<?= $d['id'] ?>" rows="2"><?= $d['retorno'] ?? '' ?></textarea>
                    <button type="button" class="btn-retorno" data-id="<?= $d['id'] ?>">💬 Salvar</button>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <!-- ✅ script.js precisa rodar DEPOIS que a tabela existe -->
    <script src="public/js/script.js"></script>
</body>
</html>
