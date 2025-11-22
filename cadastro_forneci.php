<?php

include("conexao.php");


$nome_fornecedor = mysqli_escape_string($connect,$_POST['nome_fornecedor']);
$telefone = mysqli_escape_string ($connect,$_POST['telefone']);
$endereco = mysqli_escape_string ($connect,$_POST['endereco']);

$sql = "INSERT INTO fornecedores(nome_fornecedor,telefone,endereco) VALUES ('$nome_fornecedor' ,'$telefone','$endereco')";

if(mysqli_query($connect,$sql)){

echo "Fornecedor cadastrado com sucesso!";

} 

else{

echo "Erro".mysql_connect_error();

}

mysqli_close($connect);

?>