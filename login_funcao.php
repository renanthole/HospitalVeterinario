<?php

require('./classes/conexao.php');

$email = $_POST['Usuario'];
$senha = md5($_POST['Senha']);

$LoginSQL = $conexao->query("SELECT * FROM usuarios WHERE Usuario = '$email' AND Senha = '$senha'");
$Login = mysqli_fetch_array($LoginSQL);

if(mysqli_num_rows($LoginSQL) <= 0){
    echo '<script>alert("Email ou Senha inválidos!");window.location.href="./login.php"</script>';
}else if($Login['AlterarSenha'] == 1){
    echo '<script>window.location.href="./alterarsenha.php?Usuario='.$Login['ID'].'"</script>';
}else{
    setcookie("login", $email);
    header("Location:./index.php");
}

?>