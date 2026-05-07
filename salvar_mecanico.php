<?php

include "conexao.php";

$nome = $_POST['nome'];
$status = $_POST['status_mecanico'];

$sql = "INSERT INTO mecanicos(nome, status_mecanico)
VALUES('$nome', '$status')";

$conn->query($sql);

header("Location: mecanicos.php");

?>