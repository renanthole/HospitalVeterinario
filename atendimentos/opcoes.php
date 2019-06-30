<!DOCTYPE html>
<html lang="pt-br">
<head>
<link href="../css/simple-sidebar.css" rel="stylesheet">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>-->
  <!--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>-->
</head>
<body>
<?php

require('../classes/conexao.php');

if(empty($_COOKIE['login'])){
    echo '<script>window.location.href="./login.php"</script>';
}

?>

<div class="bg-light border-right" id="sidebar-wrapper">
      <div class="sidebar-heading">
      <a href="./listaatendimentos.php" class="list-group-item list-group-item-action bg-light">Lista de Pacientes</a>
      </div>
      <div class="list-group list-group-flush">
        <a data-toggle="tab" href="#Fichas" class="list-group-item list-group-item-action bg-light">Fichas</a>
        <a data-toggle="tab" href="#Prescricoes" class="list-group-item list-group-item-action bg-light">Prescrições</a>
        <a data-toggle="tab" href="#Documentos" class="list-group-item list-group-item-action bg-light">Documentos</a>
      </div>
</div>

    
</body>
</html>