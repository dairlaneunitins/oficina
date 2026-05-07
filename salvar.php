<?php
include "conexao.php";

$nome = $_POST['nome'];
$quantidade = $_POST['quantidade'];

$sql = "INSERT INTO produtos(nome, quantidade)
VALUES('$nome', '$quantidade')";

if ($conn->query($sql) === TRUE) {
    header("Location: estoque.php");
} else {
    echo "Erro!";
}
?>