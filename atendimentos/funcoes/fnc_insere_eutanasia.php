<?php
require('../../classes/conexao.php');
if(!empty($_POST['IDAtendimento'])){
  $Usuario = $_COOKIE['login'];
  $Atendimento = $_POST['IDAtendimento'];

  $VerificaSQL = $conexao->query("SELECT * FROM eutanasia WHERE IDAtendimentos = '$Atendimento'");
  
  if(mysqli_num_rows($VerificaSQL)>0){
    echo '0';
  }else{
      $conexao->query(
          "INSERT INTO eutanasia 
          (IDAtendimentos, Ativo, Finalizado, UsuarioCadastro, DataDocumento)
          VALUES
          ('$Atendimento', 1, 1, '$Usuario', NOW())
          ");
          
    echo '1';
    }
}
?>