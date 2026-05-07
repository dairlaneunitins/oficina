<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>

        body{
            font-family: Arial;
            background: #f0f2f5;
        }

        .login{
            width:300px;
            margin:100px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0px 0px 10px #ccc;
        }

        input{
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
            cursor:pointer;
        }

        h2{
            text-align:center;
        }

    </style>

</head>

<body>

<div class="login">

<h2>Login</h2>

<form method="POST" action="login.php">

<input type="text" name="usuario" placeholder="Usuário">

<input type="password" name="senha" placeholder="Senha">

<button type="submit">Entrar</button>

</form>

</div>

</body>
</html>