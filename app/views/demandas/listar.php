<h2>Demandas</h2>
<a href="index.php?acao=novo">+ Nova Demanda</a>

<table border="1" cellpadding="5">
  <tr>
    <th>ID</th>
    <th>Título</th>
    <th>Descrição</th>
    <th>Usuário</th>
    <th>Status</th>
    <th>Prioridade</th>
    <th>Criado em</th>
    <th>Retorno</th>
  </tr>
  <?php foreach($demandas as $d): ?>
    <tr>
      <td><?= $d['id'] ?></td>
      <td><?= htmlspecialchars($d['titulo']) ?></td>
      <td><?= htmlspecialchars($d['descricao']) ?></td>
      <td><?= htmlspecialchars($d['usuario']) ?></td>
      <td><?= htmlspecialchars($d['status']) ?></td>
      <td><?= htmlspecialchars($d['prioridade']) ?></td>
      <td><?= htmlspecialchars($d['criado_em']) ?></td>
      <td><?= htmlspecialchars($d['retorno'] ?? "Sem retorno ainda") ?></td>
    </tr>
  <?php endforeach; ?>
</table>
