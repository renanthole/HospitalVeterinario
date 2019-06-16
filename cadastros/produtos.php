<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Produtos</title>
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
        <h1 class="mt-4">Produtos</h1>

        <a href="./cadastroprodutos.php">Novo Produto</a>

<?php

    $ProdutosSQL = $conexao->query("SELECT * FROM produtos") or die("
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
            <th scope="col">Preço Venda</th>
          </tr>
        </thead>
        <tbody>';

        while($Produtos = mysqli_fetch_array($ProdutosSQL)){

    echo '
          <tr>
            <th scope="row">'.$Produtos['ID'].'</th>
            <td>'.$Produtos['Nome'].'</td>
            <td>'.$Produtos['Custo'].' R$</td>
            <td>'.$Produtos['PrecoVenda'].' R$</td>';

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
