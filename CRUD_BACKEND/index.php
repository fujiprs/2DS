<?php
require_once 'config/conexao.php';

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

if ($busca !== '') {
    $sql = "SELECT * FROM produtos WHERE nome LIKE :b OR categoria LIKE :b ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':b' => "%$busca%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
}
$produtos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Gerenciamento de Produtos</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js"></script>
</head>
<body>
  <div class="container">
    <h1>Sistema de Gerenciamento de Produtos</h1>

    <div class="topbar">
      <a href="cadastrar.php" class="btn btn-success">+ Novo Produto</a>
      <form class="search" method="GET" action="index.php">
        <input type="text" name="busca" placeholder="Pesquisar por nome ou categoria"
               value="<?= htmlspecialchars($busca) ?>">
        <button type="submit" class="btn">Pesquisar</button>
        <?php if ($busca !== ''): ?>
          <a href="index.php" class="btn btn-warning">Limpar</a>
        <?php endif; ?>
      </form>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Categoria</th>
          <th>Qtd</th>
          <th>Preço</th>
          <th>Data Cadastro</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($produtos) === 0): ?>
          <tr><td colspan="7" class="msg-empty">Nenhum produto encontrado.</td></tr>
        <?php else: foreach ($produtos as $p): ?>
          <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nome']) ?></td>
            <td><?= htmlspecialchars($p['categoria']) ?></td>
            <td><?= $p['quantidade'] ?></td>
            <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
            <td><?= date('d/m/Y', strtotime($p['data_cadastro'])) ?></td>
            <td class="actions">
              <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
              <a href="#" onclick="return confirmarExclusao(<?= $p['id'] ?>)"
                 class="btn btn-danger btn-sm">Excluir</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
