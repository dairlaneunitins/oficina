<?php

include "conexao.php";

$produto = $_POST['produto'];
$quantidade = $_POST['quantidade'];

$sql = "INSERT INTO movimentacoes(produto, tipo, quantidade)
VALUES('$produto', 'Entrada', '$quantidade')";

$conn->query($sql);

$conn->query("UPDATE produtos 
SET quantidade = quantidade + $quantidade
WHERE nome='$produto'");

header("Location: estoque.php");

?>