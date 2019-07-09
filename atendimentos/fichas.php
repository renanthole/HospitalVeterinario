<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href="#PrimeiraAbordagem">Primeira Abordagem</a></li>
    <li><a data-toggle="tab" href="#FichaClinica">Ficha Clínica</a></li>
    <li><a data-toggle="tab" href="#FichaInternacao">Ficha de Internação</a></li>
    <li><a data-toggle="tab" href="#FichaCirurgia">Ficha de Cirurgias</a></li>
</ul>
<div class="container-fluid">
<div class="tab-content">
    <div id="PrimeiraAbordagem" class="tab-pane fade in active">
          <?php require("primeiraabordagem.php");?>
    </div>
    <div id="FichaClinica" class="tab-pane">
        <?php require("fichaclinica.php");?>
    </div>
    <div id="FichaInternacao" class="tab-pane fade">
      <?php require("fichainternacao.php");?>
    </div>
    <div id="FichaCirurgia" class="tab-pane fade">
      <?php require("fichacirurgia.php");?>
    </div>
</div>
</div>
</body>
</html>