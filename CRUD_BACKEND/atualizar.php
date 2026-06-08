<?php
require_once 'config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id            = (int)($_POST['id'] ?? 0);
    $nome          = trim($_POST['nome'] ?? '');
    $descricao     = trim($_POST['descricao'] ?? '');
    $categoria     = trim($_POST['categoria'] ?? '');
    $quantidade    = (int)($_POST['quantidade'] ?? 0);
    $preco         = (float)($_POST['preco'] ?? 0);
    $data_cadastro = $_POST['data_cadastro'] ?? date('Y-m-d');

    if ($id <= 0) { header("Location: index.php"); exit; }

    $sql = "UPDATE produtos
            SET nome = :nome, descricao = :descricao, categoria = :categoria,
                quantidade = :quantidade, preco = :preco, data_cadastro = :data_cadastro
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'          => $nome,
        ':descricao'     => $descricao,
        ':categoria'     => $categoria,
        ':quantidade'    => $quantidade,
        ':preco'         => $preco,
        ':data_cadastro' => $data_cadastro,
        ':id'            => $id,
    ]);

    header("Location: index.php");
    exit;
}
header("Location: index.php");
