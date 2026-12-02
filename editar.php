<?php
include "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM produtos WHERE id = :id";
$stmt = $conexao->prepare($sql);
$stmt->bindValue(':id', $id);
$stmt->execute();

$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    die("Produto não encontrado!");
}

if (isset($_POST['salvar'])) {

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $imagem = $_POST['imagem'];

    $sql = "UPDATE produtos SET
            nome = :nome,
            descricao = :descricao,
            preco = :preco,
            imagem = :imagem
            WHERE id = :id";

    $stmt = $conexao->prepare($sql);

    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':descricao', $descricao);
    $stmt->bindValue(':preco', $preco);
    $stmt->bindValue(':imagem', $imagem);
    $stmt->bindValue(':id', $id);

    $stmt->execute();

    header("Location: listar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto - La Luna Biscuit</title>
</head>
<body>

    <h1>Editar Produto</h1>

    <form method="POST">

        <label>Nome:</label>
        <input type="text" name="nome"
        value="<?php echo htmlspecialchars($produto['nome']); ?>" required>

        <br><br>

        <label>Descrição:</label>
        <textarea name="descricao"><?php echo htmlspecialchars($produto['descricao'] ?? ''); ?></textarea>

        <br><br>

        <label>Preço:</label>
        <input type="number" name="preco" step="0.01"
        value="<?php echo htmlspecialchars($produto['preco']); ?>" required>

        <br><br>

        <label>Imagem:</label>
        <input type="text" name="imagem"
        value="<?php echo htmlspecialchars($produto['imagem'] ?? ''); ?>">

        <br><br>

        <button type="submit" name="salvar">Salvar alterações</button>

    </form>

</body>
</html>
