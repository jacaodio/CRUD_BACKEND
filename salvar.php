<?php
include("conexao.php");

$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$categoria = $_POST['categoria'];
$quantidade = $_POST['quantidade'];
$preco = $_POST['preco'];
$data = $_POST['data'];

$sql = "INSERT INTO produtos
(nome, descricao, categoria, quantidade, preco, data_cadastro)
VALUES
('$nome', '$descricao', '$categoria', '$quantidade', '$preco', '$data')";

$conn->query($sql);

header("Location: index.php");
exit;
?>