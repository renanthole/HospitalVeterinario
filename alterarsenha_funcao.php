<?php
require('./classes/conexao.php');

    $id = $_POST['ID'];
    $senha = md5($_POST['Senha']);
    $confirmarsenha = md5($_POST['ConfirmarSenha']);

    $Usuario = mysqli_fetch_array($conexao->query("SELECT * FROM usuarios WHERE ID = '$id'"));

    if($senha != $confirmarsenha){
        echo '<script>alert("Senhas diferentes");window.location.href("./alterarsenha.php?Funcionario=$id");</script>';
    }else{

        $conexao->query("UPDATE usuarios SET Senha = '$senha', AlterarSenha = 0 WHERE ID = '$id'");

        setcookie("login", $Usuario['Usuario']);

        header("Location:./index.php");
    }

?>