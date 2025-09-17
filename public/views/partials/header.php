<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrativo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="header">
    <h1>Gestão de Demandas</h1>
    <nav>
        <?php if(isset($_SESSION['usuario_id'])): ?>
            <?php if($_SESSION['perfil'] === 'sindico'): ?>
                <a href="dashboard.php">Dashboard</a>
            <?php else: ?>
                <a href="minhas_demandas.php">Minhas Demandas</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-danger">Sair</a>
        <?php else: ?>
            <a href="login.php">Entrar</a>
        <?php endif; ?>
    </nav>
</header>
