<!DOCTYPE html>
<html>
<head>
<link href="../css/simple-sidebar.css" rel="stylesheet">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>-->
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
</head>
<body>
<?php

require('../classes/conexao.php');

if(empty($_COOKIE['login'])){
    echo '<script>window.location.href="./login.php"</script>';
}

?>

<div class="bg-light border-right" id="sidebar-wrapper">
      <div class="sidebar-heading"><img src="../img/logo.png" alt=""></div>
      <div class="list-group list-group-flush">
        <a href="../cadastros/cadastros.php" class="list-group-item list-group-item-action bg-light">Cadastros</a>
        <a href="../atendimentos/atendimentos.php" class="list-group-item list-group-item-action bg-light">Atendimentos</a>
        <a href="../estoque/estoque.php" class="list-group-item list-group-item-action bg-light">Estoque</a>
        <a href="../financeiro/financeiro.php" class="list-group-item list-group-item-action bg-light">Financeiro</a>
      </div>
</div>


</body>
</html>