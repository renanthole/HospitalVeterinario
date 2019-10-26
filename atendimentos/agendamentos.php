  <?php
      require('./cabecalho.php');
      require('./menulateral.php');
  ?>
  <div class="container-fluid">
    <h1 class="mt-4">Agendamentos</h1>
    <hr>
    <a href="./novoagendamento.php">Novo agendamento</a>
    <hr>
    <h4>Agenda de hoje - <?php echo date("d/m/Y")?></h4>
    <hr>
  </div>
<?php require('rodape.php'); ?>