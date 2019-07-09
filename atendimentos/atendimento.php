<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Atendimento</title>
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/simple-sidebar.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>

<style>
#rodape{
  
}
</style>

</head>

<body>

<div class="d-flex" id="wrapper">

<?php
    require('./opcoes.php');
?>

<div id="page-content-wrapper">

    <?php
        require('./cabecalho.php');
    ?>

  <div class="container-fluid">

    <div class="tab-content">
      <div id="Fichas" class="tab-pane fade in active">
          <?php require("fichas.php");?>
      </div>
      <div id="Prescricoes" class="tab-pane fade">
        <?php require("prescricoes.php");?>
      </div>
      <div id="Documentos" class="tab-pane fade">
        <?php require("documentos.php");?>
      </div>
    </div>

  </div>
  
  </div>
<!-- /#page-content-wrapper -->
<?php require('./botoes.php'); ?>
<?php require('./historico.php'); ?>
</div>
<!-- /#wrapper -->


  <!--<script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>-->

</body>

</html>
