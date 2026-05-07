<!DOCTYPE html>
<html>

<head>

<title>Entrada de Produtos</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.box{
    width:400px;
    background:white;
    margin:80px auto;
    padding:30px;
    border-radius:10px;
}

input{
    width:100%;
    padding:10px;
    margin-top:10px;
}

button{
    width:100%;
    padding:10px;
    background:green;
    color:white;
    border:none;
    margin-top:15px;
}

</style>

</head>

<body>

<div class="box">

<h2>Entrada de Produtos</h2>

<form method="POST" action="salvar_entrada.php">

<input type="text" name="produto" placeholder="Produto">

<input type="number" name="quantidade" placeholder="Quantidade">

<button type="submit">Registrar Entrada</button>

</form>

<br>

<a href="dashboard.php">Voltar</a>

</div>

</body>
</html>