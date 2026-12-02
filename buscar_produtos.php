<?php
include "conexao.php";

$sql = "SELECT * FROM produtos";
$stmt = $conexao->prepare($sql);
$stmt->execute();

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');

echo json_encode($produtos);
?>
