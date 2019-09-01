<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Atendimentos</title>
</head>

<body>

<?php
  require('./cabecalho.php');
?>

<div class="container-fluid">
  <h1 class="mt-4">Atendimentos</h1>
  <hr>
  <ul class="nav nav-tabs">
      <li class="active"><a data-toggle="tab" href="#Urgencia">Urgência</a></li>
      <li><a data-toggle="tab" href="#Internacoes">Internações</a></li>
      <li><a data-toggle="tab" href="#Ambulatorio">Ambulatório</a></li>
  </ul>
  <div class="tab-content">
      <div id="Urgencia" class="tab-pane in active">
          <?php require("listaurgencia.php");?>
      </div>
      <div id="Internacoes" class="tab-pane">
        <?php require("listainternacao.php");?>
      </div>
      <div id="Ambulatorio" class="tab-pane">
        <?php require("listaambulatorio.php");?>
      </div>
  </div>
</div>

</body>

</html>