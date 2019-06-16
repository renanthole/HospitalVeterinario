<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Atendimentos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" media="screen" href="main.css" />
    <script src="main.js"></script>
</head>
<body>

<div class="d-flex" id="wrapper">

<?php
    require('./menulateral.php');
?>

<div id="page-content-wrapper">

    <?php
        require('./cabecalho.php');
    ?>

  <div class="container-fluid">
    <h1 class="mt-4">Atendimentos</h1>
    <hr>
    <a href="./agendamentos.php">Agendamentos</a><br />
    <a href="./novoatendimento.php">Novo Atendimento</a><br />
    <hr>
    <a href="./listaatendimentos.php">Atendimentos</a>
  </div>
</div>
<!-- /#page-content-wrapper -->

</div>
<!-- /#wrapper -->

<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
$("#menu-toggle").click(function(e) {
  e.preventDefault();
  $("#wrapper").toggleClass("toggled");
});
</script>
    
</body>
</html>