<?php
include "conexao.php";

if ($_POST) {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $imagem = $_POST['imagem'];

    $sql = "INSERT INTO produtos (nome, descricao, preco, imagem)
            VALUES ('$nome', '$descricao', '$preco', '$imagem')";
    $conn->query($sql);

    header("Location: listar.php?msg=Produto cadastrado com sucesso!");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="estilo.css">

<script>
// VALIDAÇÃO DO FORMULÁRIO
function validarFormulario() {
    const nome = document.forms["formProduto"]["nome"].value.trim();
    const descricao = document.forms["formProduto"]["descricao"].value.trim();
    const preco = document.forms["formProduto"]["preco"].value;
    const imagem = document.forms["formProduto"]["imagem"].value.trim();

    if (nome.length < 3) {
        alert("O nome do produto deve ter pelo menos 3 caracteres.");
        return false;
    }

    if (descricao.length < 5) {
        alert("A descrição deve ter pelo menos 5 caracteres.");
        return false;
    }

    if (preco <= 0) {
        alert("O preço deve ser maior que zero.");
        return false;
    }

    const extensaoValida = /\.(jpg|jpeg|png|gif)$/i;
    if (!extensaoValida.test(imagem)) {
        alert("A imagem deve ser JPG, JPEG, PNG ou GIF.");
        return false;
    }

    return true; // Enviar
}
</script>

</head>
<body>

<header>
    <h1>Cadastrar Produto</h1>
</header>

<main>
    <div class="form-container">

        <h2>Novo Produto</h2>

        <form name="formProduto" method="POST" onsubmit="return validarFormulario()">

            <div class="form-group">
                <label>Nome:</label>
                <input type="text" name="nome" placeholder="Ex: Camiseta Azul" required>
            </div>

            <div class="form-group">
                <label>Descrição:</label>
                <textarea name="descricao" placeholder="Descrição do produto..." required></textarea>
            </div>

            <div class="form-group">
                <label>Preço:</label>
                <input type="number" step="0.01" name="preco" placeholder="Ex: 49.90" required>
            </div>

            <div class="form-group">
                <label>URL da Imagem:</label>
                <input type="text" name="imagem" placeholder="imagens/produto1.jpg" required>
            </div>

            <button class="btn-salvar" type="submit">Salvar Produto</button>
        </form>

        <a class="btn-voltar" href="listar.php">← Voltar ao Catálogo</a>

    </div>
</main>


</body>

</html>
