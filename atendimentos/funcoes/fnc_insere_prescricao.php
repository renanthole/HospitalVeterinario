<?php
require('../../classes/conexao.php');
if(isset($_POST['IDAtendimento'])){
  $Usuario = $_COOKIE['login'];
  $Atendimento = $_POST['IDAtendimento'];

   $conexao->query(
    "INSERT INTO prescricoes 
    (IDAtendimentos, DataDocumento, UsuarioCadastro, Ativo)
    VALUES
    ('$Atendimento', NOW(), '$Usuario', 1)
   ");

  $IDPrescricao = mysqli_insert_id($conexao);
  if($_POST && isset($_POST['IDItemPrescrito'])){
    $IDItemPrescrito = $_POST['IDItemPrescrito'];

    foreach($IDItemPrescrito as $iditemPrescrito){
        $conexao->query("INSERT INTO itprescrito
                         (IDPrescricoes, IDItemPrescrito, DataCadastro, Suspenso) 
                         VALUES
                         ($IDPrescricao, $iditemPrescrito, NOW(), 0)");
    }
}     
echo '1';
}else{
    echo '0';
}
?>