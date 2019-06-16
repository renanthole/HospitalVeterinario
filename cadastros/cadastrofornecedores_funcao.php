<?php
require('../classes/conexao.php');

$tipofornecedor = $_POST['TipoFornecedor'];
$nomefantasia = $_POST['NomeFantasia'];
$razaosocial = $_POST['RazaoSocial'];
$cpfcnpj = $_POST['CPFCNPJ'];
$rgie = $_POST['RGInscricaoEstadual'];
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

    $Verifica = $conexao->query("SELECT * FROM fornecedores WHERE CPFCNPJ = '$cpfcnpj'");

    if(mysqli_num_rows($Verifica) >= 1){
        echo '<script>window.location.href="./cadastrofornecedores.php"</script>';
    }else{

        $conexao->query("INSERT INTO fornecedores 
        (`TipoFornecedor`, `NomeFantasia`, `RazaoSocial`, `CPFCNPJ`, `RGIE`, `Rua`, `Numero`, `Complemento`, `Bairro`, `Cidade`, `UF`, `Cep`, `Telefone`, `Fax`, `Email`, `Observacao`, `DataInclusao`, `UsuarioInclusao`, `Ativo`) 
        VALUES 
        ('$tipofornecedor', '$nomefantasia', '$razaosocial', '$cpfcnpj', '$rgie', '$rua', '$numero', '$complemento', '$bairro', '$cidade', '$uf', '$cep', '$telefone', '$fax', '$email', '$observacao', NOW(), '$IDUsuario', 1)");

        header("Location:./fornecedores.php");
    }

?>