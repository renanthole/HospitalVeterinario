<?php
require('../classes/conexao.php');

$Usuario = $_GET['login'];

$Usuario = mysqli_fetch_object($conexao->query("SELECT * FROM usuarios WHERE Usuario = '$Usuario'"));

$IDUsuario = $Usuario['ID'];
$Usuario = $_POST['Usuario'];
$Nome = $_POST['Nome'];
$Permissao = $_POST['Permissao'];
$DataNascimento = $_POST['DataNascimento'];
$Descricao = $_POST['Descricao'];
$CPF = $_POST['CPF'];
$IDFuncionario = $_POST['IDFuncionario'];
$Email = $_POST['Email'];
$Senha = md5($_POST['Usuario']);

$VerificaUsuario = $conexao->query("SELECT * FROM usuarios WHERE usuario = '$Usuario' OR cpf = '$CPF'");

if(mysqli_num_rows($VerificaUsuario) >= 1){
    echo '<script>alert("Usuário já cadastrado");</script>';
}else{

    $conexao->query("INSERT INTO usuarios (IDUsuario, IDFuncionario, IDPermissao, Usuario, Nome, DataNascimento, Descricao, CPF, Email, DataCadastro, Senha, AlterarSenha, Ativo)
    VALUES ('$IDUsuario', '$IDFuncionario', '$Permissao', '$Usuario', '$Nome', '$DataNascimento', '$Descricao', '$CPF', '$Email', NOW(), '$Senha', 1, 1)");
    echo '<script>alert("Cadastrado!");</script>';
    header("Location:./cadastrousuario.php");

}

?>