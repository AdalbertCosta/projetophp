<?php
require_once __DIR__."/app/config/database.php";

if($_POST){
    $nome = $_POST['nome'];
    $cpf = preg_replace('/\D/', '', $_POST['cpf']); // remove pontos e traços
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, cpf, senha) VALUES (:nome, :cpf, :senha)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome' => $nome,
        ':cpf' => $cpf,
        ':senha' => $senha
    ]);

    echo "✅ Usuário cadastrado com sucesso!";
}
?>

<form method="post">
  <label>Nome:</label>
  <input type="text" name="nome" required><br>

  <label>CPF:</label>
  <input type="text" name="cpf" required><br>

  <label>Senha:</label>
  <input type="password" name="senha" required><br>

  <button type="submit">Cadastrar</button>
</form>
