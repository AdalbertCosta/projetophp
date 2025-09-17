<?php
session_start();
require_once __DIR__."/../../app/config/database.php";
require_once __DIR__."/../../app/controllers/DemandasController.php";

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

$controller = new DemandasController($pdo);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $controller->nova($_SESSION['usuario_id'], $_POST['titulo'], $_POST['descricao'], $_POST['prioridade']);
    header("Location: minhas_demandas.php");
    exit;
}
?>

<?php include "partials/header.php"; ?>

<main class="container">
    <h2>➕ Nova Demanda</h2>
    <form method="post">
        <label>Título:</label>
        <input type="text" name="titulo" required>
        <br><br>

        <label>Descrição:</label>
        <textarea name="descricao" required></textarea>
        <br><br>

        <label>Prioridade:</label>
        <select name="prioridade">
            <option value="baixa">Baixa</option>
            <option value="media" selected>Média</option>
            <option value="alta">Alta</option>
        </select>
        <br><br>

        <button type="submit" class="btn">Salvar</button>
        <a href="minhas_demandas.php" class="btn btn-danger">Cancelar</a>
    </form>
</main>

<?php include "partials/footer.php"; ?>
