<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
    text-align:center;
}

.menu{
    margin-top:100px;
}

a{
    display:block;
    width:250px;
    margin:15px auto;
    padding:15px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

</style>

</head>

<body>

<div class="menu">

<h1>Sistema Oficina</h1>

<a href="cadastrar.php">Cadastrar Produto</a>

<a href="estoque.php">Ver Estoque</a>

<a href="logout.php">Sair</a>

</div>

</body>
</html>
<a href="mecanicos.php">Mecânicos</a>

<a href="relatorios.php">Relatórios</a>
<a href="entrada.php">Entrada de Produtos</a>

<a href="saida.php">Saída de Produtos</a>