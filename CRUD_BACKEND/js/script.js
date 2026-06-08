// Confirmação de exclusão
function confirmarExclusao(id) {
  if (confirm("Tem certeza que deseja excluir este produto?")) {
    window.location.href = "excluir.php?id=" + id;
  }
  return false;
}

// Validação simples do formulário
function validarFormulario(form) {
  if (form.nome.value.trim() === "") { alert("Informe o nome do produto."); return false; }
  if (form.descricao.value.trim() === "") { alert("Informe a descrição."); return false; }
  if (form.categoria.value.trim() === "") { alert("Informe a categoria."); return false; }
  if (parseInt(form.quantidade.value) < 0 || form.quantidade.value === "") {
    alert("Quantidade inválida."); return false;
  }
  if (parseFloat(form.preco.value) < 0 || form.preco.value === "") {
    alert("Preço inválido."); return false;
  }
  if (form.data_cadastro.value === "") { alert("Informe a data de cadastro."); return false; }
  return true;
}
