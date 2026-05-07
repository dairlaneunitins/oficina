<?php
include "conexao.php";

$sql = "SELECT * FROM mecanicos";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>

<title>Mecânicos</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.box{
    width:500px;
    background:white;
    margin:30px auto;
    padding:20px;
    border-radius:10px;
}

input, select{
    width:100%;
    padding:10px;
    margin-top:10px;
}

button{
    width:100%;
    padding:10px;
    background:#007bff;
    color:white;
    border:none;
    margin-top:15px;
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

th, td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}

th{
    background:#007bff;
    color:white;
}

</style>

</head>

<body>

<div class="box">

<h2>Controle de Mecânicos</h2>

<form method="POST" action="salvar_mecanico.php">

<input type="text" name="nome" placeholder="Nome do Mecânico">

<select name="status_mecanico">

<option>Disponível</option>
<option>Ocupado</option>

</select>

<button type="submit">Salvar</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Nome</th>
<th>Status</th>
</tr>

<?php

while($row = $result->fetch_assoc()) {

echo "<tr>

<td>".$row['id']."</td>

<td>".$row['nome']."</td>

<td>".$row['status_mecanico']."</td>

</tr>";

}

?>

</table>

<br>

<center>
<a href='dashboard.php'>Voltar</a>
</center>

</div>

</body>
</html>