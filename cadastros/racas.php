<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<div class="container-fluid">
  <h1 class="mt-4">Raças</h1>
  <a href="./cadastroraca.php">Nova Raça</a>
  <?php
      $RacasSQL = $conexao->query("SELECT * FROM racas");
      echo '
      <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Espécie</th>
              <th scope="col">Raça</th>
            </tr>
          </thead>
          <tbody>';
          while($Racas = mysqli_fetch_array($RacasSQL)){
            $IDRacas = $Racas['IDEspecies'];
            $Especie = mysqli_fetch_array($conexao->query("SELECT * FROM especies WHERE ID = '$IDRacas'"));
            echo '
            <tr>
              <th scope="row">'.$Racas['ID'].'</th>
              <td>'.$Especie['Nome'].'</td>
              <td>'.$Racas['Nome'].'</td>
            </tr>';
          }
      echo '
          </tbody>
      </table>
      ';
  ?>
</div>
<?php require('./rodape.php'); ?>
