<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Medicamentos</title>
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
        <h1 class="mt-4">Medicamentos</h1>

        <a href="./cadastromedicamentos.php">Novo Medicamento</a>

<?php

    $MedicamentosSQL = $conexao->query("SELECT * FROM medicamentos") or die("
    <div class='alert alert-danger' role='alert'>
        Erro de conexão com o banco de dados!
    </div>");

    echo '
    <table class="table">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Nome</th>
            <th scope="col">Custo</th>
            <th scope="col">Preço de Venda</th>
          </tr>
        </thead>
        <tbody>';

        while($Medicamentos = mysqli_fetch_array($MedicamentosSQL)){

    echo '
          <tr>
            <th scope="row">'.$Medicamentos['ID'].'</th>
            <td>'.$Medicamentos['Nome'].'</td>
            <td>R$ '.$Medicamentos['Custo'].'</td>
            <td>R$ '.$Medicamentos['PrecoVenda'].'</td>';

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
