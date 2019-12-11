<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<div class="container-fluid">
  <h1 class="mt-4">Exames</h1>
  <a href="./cadastroexame.php">Novo Exame</a>
  <?php
      $ExamesSQL = $conexao->query("SELECT * FROM exames") or die("
      <div class='alert alert-danger' role='alert'>
          Erro de conexão com o banco de dados!
      </div>");
      echo '
      <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Exame</th>
            </tr>
          </thead>
          <tbody>';
          while($Exames = mysqli_fetch_array($ExamesSQL)){
          echo '
          <tr>
            <th scope="row">'.$Exames['ID'].'</th>
            <td>'.$Exames['Nome'].'</td>
          </tr>';
          }
      echo '
          </tbody>
      </table>
      ';
  ?>
</div>
<?php require('./rodape.php'); ?>
