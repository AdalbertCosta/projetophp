<form method="post" action="index.php?acao=salvar">


  <label>Título:</label><br>
  <input type="text" name="titulo" required><br><br>

  <label>Descrição:</label><br>
  <textarea name="descricao"></textarea><br><br>

  <label>Prioridade:</label><br>
  <select name="prioridade">
    <option value="baixa">Baixa</option>
    <option value="media">Média</option>
    <option value="alta">Alta</option>
  </select><br><br>

  <button type="submit">Salvar</button>
</form>
