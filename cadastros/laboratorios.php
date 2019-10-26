<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<div class="container-fluid">
  <h1 class="mt-4">Laboratorios</h1>
  <a href="./cadastrolaboratorios.php">Novo Laboratorio</a>
  <?php
    $LaboratoriosSQL = $conexao->query("SELECT * FROM laboratorios") or die("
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
            <th scope="col">CNPJ</th>
          </tr>
        </thead>
        <tbody>';
        while($Laboratorios = mysqli_fetch_array($LaboratoriosSQL)){
          echo '
          <tr>
            <th scope="row">'.$Laboratorios['ID'].'</th>
            <td>'.$Laboratorios['NomeFantasia'].'</td>
            <td>'.$Laboratorios['RazaoSocial'].'</td>
            <td>'.$Laboratorios['CNPJ'].'</td>
          </tr>';
        }
    echo '
        </tbody>
    </table>
    ';
  ?>
</div>
<?php require('./rodape.php'); ?>

