<?php

if(isset($_POST['ID'])){
    require('../../classes/conexao.php');
    $IDReceita = $_POST['ID'];
  
    $HistoricoReceita = mysqli_fetch_assoc($conexao->query("SELECT * FROM receituarios WHERE ID = '$IDReceita'"));
  
    echo $HistoricoReceita['Texto'];
  }

  ?>