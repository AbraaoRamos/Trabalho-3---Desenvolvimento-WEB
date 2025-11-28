<?php
include "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM produtos WHERE id = $id";
$result = $conn->query($sql);
$produto = $result->fetch_assoc();

if ($_POST) {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $imagem = $_POST['imagem'];

    $sql = "UPDATE produtos SET 
            nome='$nome',
            descricao='$descricao',
            preco='$preco',
            imagem='$imagem'
            WHERE id=$id";

    $conn->query($sql);

    header("Location: listar.php?msg=Produto editado com sucesso!");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="estilo.css">

<script>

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

    return true;
}
</script>

</head>
<body>

<header>
    <h1>Editar Produto</h1>
</header>

<main>
    <section class="form-box">

        <form name="formProduto" method="POST" onsubmit="return validarFormulario()">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?php echo $produto['nome']; ?>" required>

            <label>Descrição:</label>
            <textarea name="descricao" required><?php echo $produto['descricao']; ?></textarea>

            <label>Preço:</label>
            <input type="number" step="0.01" name="preco" value="<?php echo $produto['preco']; ?>" required>

            <label>URL da Imagem:</label>
            <input type="text" name="imagem" value="<?php echo $produto['imagem']; ?>" required>

            <button class="btn" type="submit">Salvar Alterações</button>
        </form>

        <a class="btn-voltar" href="listar.php">Voltar</a>

    </section>
</main>

</body>
</html>
