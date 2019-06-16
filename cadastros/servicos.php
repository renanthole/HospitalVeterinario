<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Serviços</title>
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
        <h1 class="mt-4">Serviços</h1>

        <a href="./cadastroservicos.php">Novo Serviço</a>

<?php

    $ServicosSQL = $conexao->query("SELECT * FROM servicos") or die("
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

        while($Servicos = mysqli_fetch_array($ServicosSQL)){

    echo '
          <tr>
            <th scope="row">'.$Servicos['ID'].'</th>
            <td>'.$Servicos['Nome'].'</td>
            <td>'.$Servicos['IntervaloDoses'].' '.$Servicos['TipoIntervaloServicos'].'</td>
            <td>'.$Servicos['NumeroDoses'].'</td>';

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

  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <script>
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });
  </script>

</body>

</html>
