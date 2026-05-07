<?php
include "conexao.php";

$totalProdutos = $conn->query("SELECT * FROM produtos")->num_rows;

$totalMecanicos = $conn->query("SELECT * FROM mecanicos")->num_rows;

$disponiveis = $conn->query("SELECT * FROM mecanicos 
WHERE status_mecanico='Disponível'")->num_rows;

$entradas = $conn->query("SELECT SUM(quantidade) as total 
FROM movimentacoes 
WHERE tipo='Entrada'");

$saida = $conn->query("SELECT SUM(quantidade) as total 
FROM movimentacoes 
WHERE tipo='Saída'");

$entradaTotal = $entradas->fetch_assoc();
$saidaTotal = $saida->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

<title>Relatórios</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.box{
    width:500px;
    background:white;
    margin:60px auto;
    padding:30px;
    border-radius:10px;
}

h2{
    text-align:center;
}

p{
    font-size:20px;
}

</style>

</head>

<body>

<div class="box">

<h2>Relatórios do Sistema</h2>

<p>Total de Produtos:
<b><?php echo $totalProdutos; ?></b></p>

<p>Total de Mecânicos:
<b><?php echo $totalMecanicos; ?></b></p>

<p>Mecânicos Disponíveis:
<b><?php echo $disponiveis; ?></b></p>

<p>Total de Entradas:
<b><?php echo $entradaTotal['total']; ?></b></p>

<p>Total de Saídas:
<b><?php echo $saidaTotal['total']; ?></b></p>

<br>

<center>
<a href="dashboard.php">Voltar</a>
</center>

</div>

</body>
</html>