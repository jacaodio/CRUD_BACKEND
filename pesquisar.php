    <?php
include("conexao.php");

// PEGAR O TEXTO DA BUSCA
$busca = $_GET['busca'];

// CONSULTA NO BANCO (NOME OU CATEGORIA)
$sql = "SELECT * FROM produtos 
WHERE nome LIKE '%$busca%' 
OR categoria LIKE '%$busca%'";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8">
<title>Pesquisa de Produtos</title>
</head>

<body>

<h1>Resultado da Pesquisa</h1>

<a href="index.php">Voltar</a>

<br><br>

<table border="1">

<tr>
<th>ID</th>
<th>Nome</th>
<th>Categoria</th>
<th>Quantidade</th>
<th>Preço</th>
<th>Data</th>
</tr>

<?php while($linha = $resultado->fetch_assoc()) { ?>

<tr>

<td>
<?= $linha['id']; ?>
</td>

<td>
<?= $linha['nome']; ?>
</td>

<td>
<?= $linha['categoria']; ?>
</td>

<td>
<?= $linha['quantidade']; ?>
</td>

<td>
R$ <?= $linha['preco']; ?>
</td>

<td>
<?= $linha['data_cadastro']; ?>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>