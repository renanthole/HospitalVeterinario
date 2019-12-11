<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<div class="container-fluid">
  <h1 class="mt-4">Itens para Prescrever</h1>
  <a href="./cadastraritprescricao.php">Novo Item</a>
  <?php
      $ItensSQL = $conexao->query("SELECT * FROM itensprescricao") or die("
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
          while($Itens = mysqli_fetch_array($ItensSQL)){
          echo '
          <tr>
            <th scope="row">'.$Itens['ID'].'</th>
            <td>'.$Itens['Nome'].'</td>
          </tr>';
          }
      echo '
          </tbody>
      </table>
      ';
  ?>
</div>
<?php require('./rodape.php'); ?>
