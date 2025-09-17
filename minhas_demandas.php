<?php
session_start();
require_once __DIR__."/../../app/config/database.php";
require_once __DIR__."/../../app/controllers/DemandasController.php";

// Verifica se o usuário está logado
if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

$controller = new DemandasController($pdo);
$usuarioId = $_SESSION['usuario_id'];
$demandas = $controller->listarPorUsuario($usuarioId); // Novo método no controller
?>

<?php include "partials/header.php"; ?>

<main class="container">
    <h2>📌 Minhas Demandas</h2>

    <a href="nova_demanda.php" class="btn">+ Nova Demanda</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Status</th>
                <th>Prioridade</th>
                <th>Criado em</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($demandas as $d): ?>
            <tr>
                <td><?= $d['id'] ?></td>
                <td><?= $d['titulo'] ?></td>
                <td><?= ucfirst($d['status']) ?></td>
                <td><?= ucfirst($d['prioridade']) ?></td>
                <td><?= $d['criado_em'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php include "partials/footer.php"; ?>
