<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Fornecedor</title>
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/simple-sidebar.css" rel="stylesheet">

</head>

<body>

  <div class="d-flex" id="wrapper">

    <?php
        require('./menulateral.php');
    ?>
    
    <div id="page-content-wrapper">

        <?php
            require('./cabecalho.php');
        ?>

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
            <td>'.$Fornecedores['CPFCNPJ'].'</td>';

        }
    echo '
        </tbody>
    </table>
    ';

?>


      </div>
    </div>
    <!-- /#page-content-wrapper -->

  </div>
  <!-- /#wrapper -->

  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <script>
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });
  </script>

</body>

</html>
