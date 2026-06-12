<?php
include("conexao.php");

// RECEBER DADOS DO FORMULÁRIO
$id = $_POST['id'];
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$categoria = $_POST['categoria'];
$quantidade = $_POST['quantidade'];
$preco = $_POST['preco'];
$data = $_POST['data'];

// ATUALIZAR NO BANCO
$sql = "UPDATE produtos SET
nome='$nome',
descricao='$descricao',
categoria='$categoria',
quantidade='$quantidade',
preco='$preco',
data_cadastro='$data'
WHERE id=$id";

$conn->query($sql);

// VOLTAR PARA A LISTA
header("Location: index.php");

?>