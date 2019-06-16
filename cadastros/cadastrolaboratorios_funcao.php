<?php
require('../classes/conexao.php');

$nomefantasia = $_POST['NomeFantasia'];
$razaosocial = $_POST['RazaoSocial'];
$cnpj = $_POST['CNPJ'];
$inscricaoestadual = $_POST['InscricaoEstadual'];
$telefone = $_POST['Telefone'];
$fax = $_POST['Fax'];
$cep = $_POST['CEP'];
$rua = $_POST['Rua'];
$numero = $_POST['Numero'];
$bairro = $_POST['Bairro'];
$cidade = $_POST['Cidade'];
$uf = $_POST['Estado'];
$complemento = $_POST['Complemento'];
$email = $_POST['Email'];
$observacao = $_POST['Observacao'];

$login = $_COOKIE["login"];

    $Usuario = mysqli_fetch_array($conexao->query("SELECT * FROM usuarios WHERE Email = '$login'"));
    $IDUsuario = $Usuario['ID'];

    $Verifica = $conexao->query("SELECT * FROM laboratorios WHERE CNPJ = '$cnpj'");

    if(mysqli_num_rows($Verifica) >= 1){
        echo '<script>window.location.href="./cadastrolaboratorios.php"</script>';
    }else{

        $conexao->query("INSERT INTO laboratorios 
        (`NomeFantasia`, `RazaoSocial`, `CNPJ`, `IE`, `Rua`, `Numero`, `Complemento`, `Bairro`, `Cidade`, `UF`, `Cep`, `Telefone`, `Fax`, `Email`, `Observacao`, `DataInclusao`, `UsuarioInclusao`, `Ativo`) 
        VALUES 
        ('$nomefantasia', '$razaosocial', '$cnpj', '$inscricaoestadual', '$rua', '$numero', '$complemento', '$bairro', '$cidade', '$uf', '$cep', '$telefone', '$fax', '$email', '$observacao', NOW(), '$IDUsuario', 1)");

        header("Location:./laboratorios.php");
    }

?>