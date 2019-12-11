<?php
require('../../classes/conexao.php');
if(isset($_POST['Exame'])){
    $NomeExame = $_POST['Exame'];
    $Login = $_COOKIE['login'];
    $conexao->query("INSERT INTO exames (Nome, DataCadastro, UsuarioCadastro, Ativo) VALUES ('$NomeExame', Now(), '$Login', 1)");
echo '1';
}else{
    echo '0';
}
?>