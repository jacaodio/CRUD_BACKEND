<?php
include("conexao.php");
$page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="sidebar">
    <h2>📦 Sistema</h2>

    <a href="index.php" class="<?= $page == 'index.php' ? 'active' : '' ?>">🏠 Dashboard</a>
    <a href="cadastrar.php" class="<?= $page == 'cadastrar.php' ? 'active' : '' ?>">➕ Cadastrar</a>
</div>

<div class="main">

    <div class="form-box">

        <h1>➕ Cadastrar Produto</h1>
        <p>Preencha os dados abaixo para adicionar um novo produto</p>

        <form action="salvar.php" method="POST">

            <div class="input-group">
                <label>Nome</label>
                <input type="text" name="nome" required>
            </div>

            <div class="input-group">
                <label>Descrição</label>
                <input type="text" name="descricao" required>
            </div>

            <div class="input-group">
                <label>Categoria</label>
                <input type="text" name="categoria" required>
            </div>

            <div class="row">

                <div class="input-group">
                    <label>Quantidade</label>
                    <input type="number" name="quantidade" required>
                </div>

                <div class="input-group">
                    <label>Preço</label>
                    <input type="number" step="0.01" name="preco" required>
                </div>

            </div>

            <div class="input-group">
                <label>Data</label>
                <input type="date" name="data" required>
            </div>

            <button type="submit">💾 Salvar Produto</button>

        </form>

    </div>

</div>

</body>
</html>