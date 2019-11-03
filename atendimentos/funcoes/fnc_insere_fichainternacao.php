<?php
require('../../classes/conexao.php');
  if(!empty($_POST['FichaInternado'])){
    $FichaInternado = strtoupper($_POST['FichaInternado']);
    $IDAtendimento = $_POST['IDAtendimento'];
    $Usuario = $_COOKIE['login'];
    $conexao->query(
      "INSERT INTO fichainternacao 
       (IDAtendimentos, Descricao, DataDocumento, UsuarioCadastro, Ativo)
       VALUES
       ('$IDAtendimento', '$FichaInternado', NOW(), '$Usuario', 1)
      ");
    echo '1';
  }else{
    echo '0';
  }
?>