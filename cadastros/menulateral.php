<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" type="text/css" media="screen" href="../vendor/css/bootstrap.css" />
<link href="../css/simple-sidebar.css" rel="stylesheet">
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