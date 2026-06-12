
<?php
include("conexao.php");

$page = basename($_SERVER['PHP_SELF']);

$sql = "SELECT * FROM produtos";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Produtos</title>
   <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="sidebar">

    <h2>📦 Sistema</h2>

    <a href="index.php" class="<?= $page == 'index.php' ? 'active' : '' ?>">🏠 Dashboard</a>
    <a href="cadastrar.php" class="<?= $page == 'cadastrar.php' ? 'active' : '' ?>">➕ Cadastrar</a>

</div>

</div>
<div class="main">

    <h1>Dashboard de Produtos</h1>

    <!-- CARDS -->
    <div class="cards">

        <div class="card blue">
            <h3>Total Produtos</h3>
            <p><?= $conn->query("SELECT COUNT(*) as t FROM produtos")->fetch_assoc()['t']; ?></p>
        </div>

        <div class="card green">
            <h3>Valor Estoque</h3>
            <p>
                R$ <?= number_format(
                    $conn->query("SELECT SUM(preco * quantidade) as v FROM produtos")->fetch_assoc()['v'] ?? 0,
                    2, ',', '.'
                ); ?>
            </p>
        </div>

        <div class="card orange">
            <h3>Categorias</h3>
            <p><?= $conn->query("SELECT COUNT(DISTINCT categoria) as c FROM produtos")->fetch_assoc()['c']; ?></p>
        </div>

    </div>

    <!-- TABELA -->
    <div class="table-box">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Qtd</th>
                    <th>Preço</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>

            <?php while($p = $resultado->fetch_assoc()) { ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= $p['nome'] ?></td>
                    <td><?= $p['categoria'] ?></td>
                    <td><?= $p['quantidade'] ?></td>
                    <td>R$ <?= number_format($p['preco'],2,',','.') ?></td>
                    <td>
                        <a class="edit" href="editar.php?id=<?= $p['id'] ?>">Editar</a>
                        <a class="delete" href="excluir.php?id=<?= $p['id'] ?>" onclick="return confirm('Excluir?')">Excluir</a>
                    </td>
                </tr>
            <?php } ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>