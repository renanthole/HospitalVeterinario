<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<div class="container-fluid">
  <h1 class="mt-4">Espécies</h1>
  <a href="./cadastroespecies.php">Nova Espécie</a>
  <?php
      $TiposAnimaisSQL = $conexao->query("SELECT * FROM especies");
      echo '
      <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Espécie</th>
            </tr>
          </thead>
          <tbody>';
          while($TiposAnimais = mysqli_fetch_array($TiposAnimaisSQL)){
            echo '
            <tr>
              <th scope="row">'.$TiposAnimais['ID'].'</th>
              <td>'.$TiposAnimais['Nome'].'</td>
            </tr>';
          }
      echo '
          </tbody>
      </table>
      ';
  ?>
</div>
<?php require('./rodape.php'); ?>
