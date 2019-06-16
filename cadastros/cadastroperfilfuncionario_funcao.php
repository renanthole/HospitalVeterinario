<?php
require('../classes/conexao.php');


$nome = $_POST['Nome'];

    $Verifica = $conexao->query("SELECT * FROM tipofuncionarios WHERE Nome = '$nome'");

    if(mysqli_num_rows($Verifica)>=1){
        echo '<script>alert("Perfil já cadastrado");window.location.href("cadastroperfilfuncionario.php")</script>';
    }else{
        $conexao->query("INSERT INTO tipofuncionarios (Nome, Ativo) VALUES ('$nome', 1)") or die("Ops, algo deu errado.");

        header("Location:./perfilfuncionario.php");
    }