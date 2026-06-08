<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Produto</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js"></script>
</head>
<body>
  <div class="container">
    <h2>Cadastrar Produto</h2>
    <form action="salvar.php" method="POST" onsubmit="return validarFormulario(this)">
      <div class="field">
        <label>Nome do Produto</label>
        <input type="text" name="nome" maxlength="150" required>
      </div>
      <div class="field">
        <label>Descrição</label>
        <textarea name="descricao" required></textarea>
      </div>
      <div class="field">
        <label>Categoria</label>
        <input type="text" name="categoria" maxlength="100" required>
      </div>
      <div class="field">
        <label>Quantidade</label>
        <input type="number" name="quantidade" min="0" required>
      </div>
      <div class="field">
        <label>Preço (R$)</label>
        <input type="number" step="0.01" min="0" name="preco" required>
      </div>
      <div class="field">
        <label>Data de Cadastro</label>
        <input type="date" name="data_cadastro" value="<?= date('Y-m-d') ?>" required>
      </div>
      <div class="actions">
        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="index.php" class="btn btn-warning">Cancelar</a>
      </div>
    </form>
  </div>
</body>
</html>
