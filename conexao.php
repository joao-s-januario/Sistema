<?php
$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "farmacia";

$connect = mysqli_connect($servidor, $usuario, $senha, $banco);

if (mysqli_connect_error()) {
    die("Erro de conexão: " . mysqli_connect_error());
}

mysqli_set_charset($connect, "utf8");
?>
