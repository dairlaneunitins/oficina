<?php
include "conexao.php";

$sql = "SELECT * FROM produtos";
$result = $conn->query($sql);

$mov = "SELECT * FROM movimentacoes ORDER BY data_mov DESC";
$movimentacoes = $conn->query($mov);
?>

<!DOCTYPE html>
<html>

<head>

<title>Estoque</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

table{
    width:80%;
    margin:auto;
    border-collapse:collapse;
    background:white;
}

th, td{
    padding:12px;
    border:1px solid #ccc;
    text-align:center;
}

th{
    background:#007bff;
    color:white;
}

h2{
    text-align:center;
}

.box{
    margin-top:40px;
}

</style>

</head>

<body>

<h2>Produtos em Estoque</h2>

<table>

<tr>
<th>ID</th>
<th>Produto</th>
<th>Quantidade</th>
<th>Ação</th>
</tr>

<?php

while($row = $result->fetch_assoc()) {

echo "<tr>

<td>".$row['id']."</td>

<td>".$row['nome']."</td>

<td>".$row['quantidade']."</td>

<td>
<a href='excluir.php?id=".$row['id']."'>
Excluir
</a>
</td>

</tr>";

}

?>

</table>

<div class="box">

<h2>Movimentações de Entrada e Saída</h2>

<table>

<tr>
<th>ID</th>
<th>Produto</th>
<th>Tipo</th>
<th>Quantidade</th>
<th>Data</th>
</tr>

<?php

while($m = $movimentacoes->fetch_assoc()) {

echo "<tr>

<td>".$m['id']."</td>

<td>".$m['produto']."</td>

<td>".$m['tipo']."</td>

<td>".$m['quantidade']."</td>

<td>".$m['data_mov']."</td>

</tr>";

}

?>

</table>

</div>

<br><br>

<center>
<a href="dashboard.php">Voltar</a>
</center>

</body>
</html>