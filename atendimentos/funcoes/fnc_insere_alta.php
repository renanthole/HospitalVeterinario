<?php
require('../../classes/conexao.php');
if(!empty($_POST['NomeMotivoAltas'])){
    $MotivoAltas = $_POST['IDMotivoAltas'];
    $DataRetorno = $_POST['DataRetorno'];
    $IDAtendimento = $_POST['IDAtendimento'];

    $conexao->query(
        "UPDATE atendimentos SET
         IDMotivoAlta = '$MotivoAltas',
         DataAlta = NOW(),
         Ativo = 0
         WHERE ID = '$IDAtendimento'
        ");

    $Leito = mysqli_fetch_assoc($conexao->query("SELECT * FROM atendimentos WHERE ID = '$IDAtendimento'"));
    $IDLeito = $Leito['IDLeitos'];

    $conexao->query(
        "UPDATE leitos SET
         Disponivel = 1
         WHERE ID = '$IDLeito'
        ");
    echo '1';
}else{
    echo '0';
}

?>