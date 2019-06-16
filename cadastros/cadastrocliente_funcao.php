<?php

require('../classes/conexao.php');

$usuario = $_COOKIE['login'];

$nome = $_POST['Nome'];
$nascimento = $_POST['DataNascimento'];
$celular = $_POST['Celular'];
$telefone = $_POST['Telefone'];
$email = $_POST['Email'];
$cpf = $_POST['CPF'];
$rg = $_POST['RG'];
$cep = $_POST['CEP'];
$rua = $_POST['Rua'];
$bairro = $_POST['Bairro'];
$numero = $_POST['Numero'];
$cidade = $_POST['Cidade'];
$estado = $_POST['Estado'];

$ConsultaSQL = $conexao->query("SELECT * FROM clientes WHERE CPF = '$cpf' OR RG = '$rg'");
if(mysqli_num_rows($ConsultaSQL)>=1){
    echo '<script>alert("Cliente já cadastrado"); window.location.href="./cadastrocliente.php"</script>';
}else{

    $conexao->query("INSERT INTO clientes (Nome, DataNascimento, Celular, Telefone, Email, CPF, RG, CEP, Rua, Bairro, Numero, Cidade, Estado, Ativo, DataCadastro, UsuarioCadastro)
     VALUES ('$nome', '$nascimento', '$celular', '$telefone', '$email', '$cpf', '$rg', '$cep', '$rua', '$bairro', '$numero', '$cidade', '$estado', 1, NOW(), '$usuario')");

     $Cliente = mysqli_fetch_array($conexao->query("SELECT * FROM clientes WHERE CPF = '$cpf'"));

     header("Location:./cadastroanimal.php?Cliente=".$Cliente['ID']);
}

?>