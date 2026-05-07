<?php
session_start();

include "conexao.php";

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email='$usuario' AND senha='$senha'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $_SESSION['usuario'] = $usuario;

    header("Location: dashboard.php");

} else {

    echo "Login inválido";

}
?>