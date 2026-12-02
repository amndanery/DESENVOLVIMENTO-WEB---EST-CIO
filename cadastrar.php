<?php
include "conexao.php";

if (isset($_POST['cadastrar'])) {

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $imagem = $_POST['imagem'];

    $sql = "INSERT INTO produtos (nome, descricao, preco, imagem)
            VALUES (:nome, :descricao, :preco, :imagem)";

    $stmt = $conexao->prepare($sql);

    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':descricao', $descricao);
    $stmt->bindValue(':preco', $preco);
    $stmt->bindValue(':imagem', $imagem);

    $stmt->execute();

    echo "Produto cadastrado com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto - La Luna Biscuit</title>
</head>
<body>

    <h1>Cadastrar Produto</h1>

    <form method="POST">

        <label>Nome do produto:</label>
        <input type="text" name="nome" required>

        <br><br>

        <label>Descrição:</label>
        <textarea name="descricao"></textarea>

        <br><br>

        <label>Preço:</label>
        <input type="number" name="preco" step="0.01" required>

        <br><br>

        <label>Imagem (nome do arquivo):</label>
        <input type="text" name="imagem">

        <br><br>

        <button type="submit" name="cadastrar">Cadastrar produto</button>

    </form>

</body>
</html>