<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Agendamentos</title>
</head>
<body>
  <?php
      require('./cabecalho.php');
  ?>
  <div class="container-fluid">
    <h1 class="mt-4">Agendamentos</h1>
    <hr>
    <a href="./novoagendamento.php">Novo agendamento</a>
    <hr>
    <h4>Agenda de hoje - <?php echo date("d/m/Y")?></h4>
    <hr>
  </div>
</body>
</html>