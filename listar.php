<?php
include "conexao.php";

$sql = "SELECT * FROM produtos";
$stmt = $conexao->prepare($sql);
$stmt->execute();

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos - La Luna Biscuit</title>
</head>
<body>

    <h1>Produtos cadastrados</h1>

    <?php foreach ($produtos as $produto) { ?>

        <h2><?php echo htmlspecialchars($produto['nome']); ?></h2>

        <p><?php echo htmlspecialchars($produto['descricao'] ?? ''); ?></p>

        <p>Preço: R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>

        <p>Imagem: <?php echo htmlspecialchars($produto['imagem'] ?? ''); ?></p>
		<a href="editar.php?id=<?php echo $produto['id']; ?>">Editar</a>
		<a href="excluir.php?id=<?php echo $produto['id']; ?>"
		onclick="return confirm('Deseja realmente excluir este produto?');">
		Excluir
		</a>

        <hr>

    <?php } ?>

</body>
</html>
