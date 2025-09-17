<?php
session_start();

// Destroi todas as variáveis de sessão
$_SESSION = [];

// Encerra a sessão
session_destroy();

// Redireciona para login
header("Location: views/login.php");
exit;
