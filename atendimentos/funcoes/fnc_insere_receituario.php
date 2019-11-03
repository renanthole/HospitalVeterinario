<?php
require('../../classes/conexao.php');
if(!empty($_POST['Receituario'])){
  $Receituario = $_POST['Receituario'];
  $Usuario = $_COOKIE['login'];
  $Atendimento = $_POST['IDAtendimento'];

  $conexao->query(
      "INSERT INTO Receituarios 
      (IDAtendimentos, Texto, Ativo, Finalizado, UsuarioCadastro, DataDocumento)
      VALUES
      ('$Atendimento', '$Receituario', 1, 1, '$Usuario', NOW())
      ");
      
echo '1';
}else{
    echo '0';
}
?>