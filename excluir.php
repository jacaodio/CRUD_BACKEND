<?php
include("conexao.php");

// PEGAR ID DO PRODUTO
$id = $_GET['id'];

// COMANDO PARA EXCLUIR
$sql = "DELETE FROM produtos WHERE id=$id";

$conn->query($sql);

// VOLTAR PARA A LISTA
header("Location: index.php");

?>