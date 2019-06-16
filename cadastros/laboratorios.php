<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Laboratorio</title>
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
            <td>'.$Laboratorios['CNPJ'].'</td>';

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
