```php
<?php
include("conexao.php");

$page = basename($_SERVER['PHP_SELF']);

// PEGAR ID
$id = $_GET['id'];

// BUSCAR PRODUTO
$sql = "SELECT * FROM produtos WHERE id = $id";
$resultado = $conn->query($sql);

$produto = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="sidebar">
    <h2>📦 Sistema</h2>

    <a href="index.php"
       class="<?= $page == 'index.php' ? 'active' : '' ?>">
        🏠 Dashboard
    </a>

    <a href="cadastrar.php"
       class="<?= $page == 'cadastrar.php' ? 'active' : '' ?>">
        ➕ Cadastrar
    </a>

    <a href="editar.php?id=<?= $produto['id']; ?>"
       class="<?= $page == 'editar.php' ? 'active' : '' ?>">
        ✏️ Editar Produto
    </a>

</div>

<div class="main">

    <div class="form-box">

        <h1>✏️ Editar Produto</h1>
        <p>Altere as informações do produto abaixo</p>

        <form action="atualizar.php" method="POST">

            <!-- ID oculto -->
            <input type="hidden"
                   name="id"
                   value="<?= $produto['id']; ?>">

            <div class="input-group">
                <label>Nome</label>
                <input type="text"
                       name="nome"
                       value="<?= $produto['nome']; ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Descrição</label>
                <input type="text"
                       name="descricao"
                       value="<?= $produto['descricao']; ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Categoria</label>
                <input type="text"
                       name="categoria"
                       value="<?= $produto['categoria']; ?>"
                       required>
            </div>

            <div class="row">

                <div class="input-group">
                    <label>Quantidade</label>
                    <input type="number"
                           name="quantidade"
                           value="<?= $produto['quantidade']; ?>"
                           required>
                </div>

                <div class="input-group">
                    <label>Preço</label>
                    <input type="number"
                           step="0.01"
                           name="preco"
                           value="<?= $produto['preco']; ?>"
                           required>
                </div>

            </div>

            <div class="input-group">
                <label>Data</label>
                <input type="date"
                       name="data"
                       value="<?= $produto['data_cadastro']; ?>"
                       required>
            </div>

            <button type="submit">
                💾 Atualizar Produto
            </button>

        </form>

    </div>

</div>

</body>
</html>
```

