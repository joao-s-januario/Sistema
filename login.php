
<?php
session_start();
include("conexao.php");

$erro = array();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($connect, $_POST['email']);
    $senha = trim($_POST['senha']);

    $_SESSION['email'] = $email;
    $_SESSION['senha'] = $senha;

    $sql_code = "SELECT id, nome,senha FROM usuarios WHERE email = '$email'";
    $sql_query = mysqli_query($connect, $sql_code) or die(mysqli_error($connect));

    $dado = mysqli_fetch_assoc($sql_query);
    $total = mysqli_num_rows($sql_query);

    if ($total == 0) {   
        $erro[] = "Este email não pertence a nenhum usuário.";
    } else {
        // Se tua senha estiver com MD5:
         $senha = md5($senha);

        if ($dado['senha'] === $senha) {
            $_SESSION['usuarios'] = $dado['id'];

            $_SESSION['nome']  = $dado['nome'] ; 
            header("Location: Menu_principal.php");
            
            exit;
        } else {
            $erro[] = "Senha incorreta.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Farmácia</title>
    <link rel="stylesheet" href="login_style.css">
</head>
<body>

    <div class="login-container">
        <div class="logo">
            <img src="medi.jpg" alt="Logo da Farmácia">
          
        </div>

        <h3>Login</h3>

        <?php 
        if (count($erro) > 0) {
            foreach ($erro as $msg) {
                echo "<p class='error'>$msg</p>";
            }
        }
        ?>

        <form method="POST" action="">
            <input 
                value="<?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?>" 
                name="email" 
                placeholder="Email" 
                type="text" 
                required
            >
            <input 
                name="senha" 
                placeholder="Senha" 
                type="password" 
                required
            >
            <a href="#">Esqueceu a sua senha?</a>
            <input value="Entrar" type="submit">
        </form>
    </div>

</body>
</html>
