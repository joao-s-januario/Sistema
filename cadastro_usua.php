

<?php

include("conexao.php");


?>

<div class ="row"> 

<div class="col s12 m6 pus-m3 ">
<a href="" class="col-sm-3 btn btn-prmary" role ="button">Cadastrar Usuario</a>
 
<form >
<div class="input-field col s12">
    <input type="text" name="nome" id="nome">
    <label for="nome">Nome</label>
</div>

<div class="input-field col s12">
    <input type="text" name="email" id="email">
    <label for="email">Email</label>
</div>
<div class="input-field col s12">
    <input type="password" name="senha" id="senha">
    <label for="senha">senha</label>
</div>
<div class="input-field col s12">
    <input type="checkbox" name="nivel" id="nivel">
    <label for="nivel">Nivel de acesso </label>

</div>

</form>
</div>
</div>


