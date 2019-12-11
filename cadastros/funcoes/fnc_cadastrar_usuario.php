<?php
require('../../classes/conexao.php');
    $Usuario = $_POST['Usuario'];
    $Nome = $_POST['Nome'];
    $DataNascimento = $_POST['DataNascimento'];
    $Permissao = $_POST['Permissao'];
    $Descricao = $_POST['Descricao'];
    $CPF = $_POST['CPF'];
    $IDFuncionario = $_POST['IDFuncionario'];
    $Email = $_POST['Email'];
    $Senha = md5($_POST['Usuario']);
    $UsuarioLogado = $_COOKIE['login'];
    $VerificaUsuario = $conexao->query("SELECT * FROM usuarios WHERE usuario = '$Usuario' OR cpf = '$CPF'");
    if(mysqli_num_rows($VerificaUsuario) >= 1){
        echo '0';
    }else{
        $conexao->query(
            "INSERT INTO usuarios 
             (IDFuncionario, IDPermissao, Usuario, Nome, DataNascimento, Descricao, CPF, Email, DataCadastro, Senha, AlterarSenha, UsuarioCadastro, Ativo)
             VALUES
             ('$IDFuncionario', '$Permissao', '$Usuario', '$Nome', '$DataNascimento', '$Descricao', '$CPF', '$Email', NOW(), '$Senha', 1, '$UsuarioLogado', 1)");
        echo '1';
    }
?>