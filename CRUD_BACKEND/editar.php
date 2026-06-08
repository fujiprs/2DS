<?php
require_once 'config/conexao.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();

if (!$p) { die("Produto não encontrado. <a href='index.php'>Voltar</a>"); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Produto</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js"></script>
</head>
<body>
  <div class="container">
    <h2>Editar Produto #<?= $p['id'] ?></h2>
    <form action="atualizar.php" method="POST" onsubmit="return validarFormulario(this)">
      <input type="hidden" name="id" value="<?= $p['id'] ?>">

      <div class="field">
        <label>Nome do Produto</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($p['nome']) ?>" required>
      </div>
      <div class="field">
        <label>Descrição</label>
        <textarea name="descricao" required><?= htmlspecialchars($p['descricao']) ?></textarea>
      </div>
      <div class="field">
        <label>Categoria</label>
        <input type="text" name="categoria" value="<?= htmlspecialchars($p['categoria']) ?>" required>
      </div>
      <div class="field">
        <label>Quantidade</label>
        <input type="number" name="quantidade" min="0" value="<?= $p['quantidade'] ?>" required>
      </div>
      <div class="field">
        <label>Preço (R$)</label>
        <input type="number" step="0.01" min="0" name="preco" value="<?= $p['preco'] ?>" required>
      </div>
      <div class="field">
        <label>Data de Cadastro</label>
        <input type="date" name="data_cadastro" value="<?= $p['data_cadastro'] ?>" required>
      </div>
      <div class="actions">
        <button type="submit" class="btn btn-success">Atualizar</button>
        <a href="index.php" class="btn btn-warning">Cancelar</a>
      </div>
    </form>
  </div>
</body>
</html>
