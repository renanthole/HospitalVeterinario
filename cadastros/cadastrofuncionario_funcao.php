<?php
require('../classes/conexao.php');

$Perfil = $_POST['Perfil'];
$CRMV = $_POST['CRMV'];
$Nome = $_POST['Nome'];
$CPF = $_POST['CPF'];
$RG = $_POST['RG'];
$DataNascimento = $_POST['DataNascimento'];
$CEP = $_POST['CEP'];
$Rua = $_POST['Rua'];
$Bairro = $_POST['Bairro'];
$Numero = $_POST['Numero'];
$Cidade = $_POST['Cidade'];
$Estado = $_POST['Estado'];
$DataContratacao = $_POST['DataContratacao'];
$Celular = $_POST['Celular'];
$Telefone = $_POST['Telefone'];
$Email = $_POST['Email'];
$Usuario = $_COOKIE['login'];

$Verifica = $conexao->query("SELECT * FROM funcionarios WHERE CPF = '$CPF' OR RG = '$RG'");

if(mysqli_num_rows($ConsultaSQL)>=1){
    echo '<script>alert("Cliente já cadastrado"); window.location.href="./cadastrocliente.php"</script>';
}else{

    $conexao->query(
        "INSERT INTO `funcionarios`
        (`IDTipoFuncionarios`, `IDEmpresas`, `CRMV`, `Nome`, `DataNascimento`, `Celular`, `Telefone`, `Email`, `CPF`, `RG`, `CEP`, `Rua`, `Bairro`, `Numero`, `Cidade`, `Estado`, `DataContratacao`, `Ativo`, `DataCadastro`, `UsuarioCadastro`) 
        VALUES
        ('$Perfil', 1, '$CRMV', '$Nome', '$DataNascimento', '$Celular', '$Telefone', '$Email', '$CPF', '$RG', '$CEP', '$Rua', '$Bairro', '$Numero', '$Cidade', '$Estado', '$DataContratacao', 1, NOW(), '$Usuario')
        ");

        header("Location:./cadastrofuncionario.php");

}

?>