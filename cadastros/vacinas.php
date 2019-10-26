<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<div class="container-fluid">
  <h1 class="mt-4">Vacinas</h1>
  <a href="./cadastrovacinas.php">Nova Vacina</a>
  <?php
      $VacinasSQL = $conexao->query("SELECT * FROM vacinas") or die("
      <div class='alert alert-danger' role='alert'>
          Erro de conexão com o banco de dados!
      </div>");
      echo '
      <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Nome</th>
              <th scope="col">Intervalo</th>
              <th scope="col">Nº de Doses</th>
            </tr>
          </thead>
          <tbody>';
          while($Vacinas = mysqli_fetch_array($VacinasSQL)){
            echo '
            <tr>
              <th scope="row">'.$Vacinas['ID'].'</th>
              <td>'.$Vacinas['Nome'].'</td>
              <td>'.$Vacinas['IntervaloDoses'].' '.$Vacinas['TipoIntervaloVacinas'].'</td>
              <td>'.$Vacinas['NumeroDoses'].'</td>
              </tr>';
          }
      echo '
          </tbody>
      </table>
      ';
  ?>
</div>
<?php require('./rodape.php'); ?>

