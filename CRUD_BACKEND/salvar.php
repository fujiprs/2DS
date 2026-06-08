<?php
require_once 'config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome          = trim($_POST['nome'] ?? '');
    $descricao     = trim($_POST['descricao'] ?? '');
    $categoria     = trim($_POST['categoria'] ?? '');
    $quantidade    = (int)($_POST['quantidade'] ?? 0);
    $preco         = (float)($_POST['preco'] ?? 0);
    $data_cadastro = $_POST['data_cadastro'] ?? date('Y-m-d');

    if ($nome === '' || $descricao === '' || $categoria === '') {
        die("Preencha todos os campos obrigatórios. <a href='cadastrar.php'>Voltar</a>");
    }

    $sql = "INSERT INTO produtos (nome, descricao, categoria, quantidade, preco, data_cadastro)
            VALUES (:nome, :descricao, :categoria, :quantidade, :preco, :data_cadastro)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'          => $nome,
        ':descricao'     => $descricao,
        ':categoria'     => $categoria,
        ':quantidade'    => $quantidade,
        ':preco'         => $preco,
        ':data_cadastro' => $data_cadastro,
    ]);

    header("Location: index.php");
    exit;
}
header("Location: index.php");
