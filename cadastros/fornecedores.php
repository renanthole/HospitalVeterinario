<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<div class="container-fluid">
  <h1 class="mt-4">Fornecedores</h1>
  <a href="./cadastrofornecedores.php">Novo Fornecedor</a>
  <?php
      $FornecedoresSQL = $conexao->query("SELECT * FROM fornecedores") or die("
      <div class='alert alert-danger' role='alert'>
          Erro de conexão com o banco de dados!
      </div>");
      echo '
      <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Nome Fantasia</th>
              <th scope="col">Razão Social</th>
              <th scope="col">CPF/CNPJ</th>
            </tr>
          </thead>
          <tbody>';
          while($Fornecedores = mysqli_fetch_array($FornecedoresSQL)){
            echo '
            <tr>
              <th scope="row">'.$Fornecedores['ID'].'</th>
              <td>'.$Fornecedores['NomeFantasia'].'</td>
              <td>'.$Fornecedores['RazaoSocial'].'</td>
              <td>'.$Fornecedores['CPFCNPJ'].'</td>
            </tr>';
          }
      echo '
          </tbody>
      </table>
      ';
  ?>
</div>
<?php require('./rodape.php'); ?>

