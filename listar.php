<?php
include "conexao.php";
$sql = "SELECT * FROM produtos";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Produtos</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<header>
    <h1>Catálogo de Produtos</h1>
    <a class="btn" href="cadastrar.php">Cadastrar Novo Produto</a>
</header>

<!-- MENSAGEM DE SUCESSO -->
<?php if (isset($_GET['msg'])): ?>
<div id="msgBox" class="msg">
    <?php echo $_GET['msg']; ?>
</div>
<?php endif; ?>

<main>
    <section class="catalogo">
        <?php while($row = $result->fetch_assoc()): ?>
        <div class="produto">
            <img src="<?php echo $row['imagem']; ?>" alt="<?php echo $row['nome']; ?>">
            <h3><?php echo $row['nome']; ?></h3>
            <p><?php echo $row['descricao']; ?></p>
            <span class="preco">
                R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?>
            </span>

            <div class="acoes">
                <a class="btn-editar" href="editar.php?id=<?php echo $row['id']; ?>">Editar</a>
                <a class="btn-excluir" href="excluir.php?id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Excluir este produto?')">Excluir</a>
            </div>
        </div>
        <?php endwhile; ?>
    </section>
</main>

<footer>
    <p>© 2025 - Catálogo</p>
</footer>


<script>
setTimeout(() => {
    let msg = document.getElementById("msgBox");
    if (msg) msg.style.display = "none";
}, 4000);
</script>

</body>
</html>
