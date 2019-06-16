<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Perfil</title>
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
        <h1 class="mt-4">Perfis</h1>

        <a href="./cadastroperfilfuncionario.php">Novo Perfil</a>

<?php

    $tipofuncionariosSQL = $conexao->query("SELECT * FROM tipofuncionarios") or die("
    <div class='alert alert-danger' role='alert'>
        Erro de conexão com o banco de dados!
    </div>");

    echo '
    <table class="table">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Nome</th>
            <th scope="col">Ativo</th>
            <th scope="col">Opções</th>
          </tr>
        </thead>
        <tbody>';

        while($tipofuncionarios = mysqli_fetch_array($tipofuncionariosSQL)){

    echo '
          <tr>
            <th scope="row">'.$tipofuncionarios['ID'].'</th>
            <td>'.$tipofuncionarios['Nome'].'</td>
            <td>'.$tipofuncionarios['Ativo'].'</td>
            <td><a href="./cadastroperfilfuncionario.php?Altera='.$tipofuncionarios['Nome'].'&&ID='.$tipofuncionarios['ID'].'">Alterar</a> | <a href="./cadastroperfilfuncionario.php?Excluir='.$tipofuncionarios['Ativo'].'">Excluir</a></td>';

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
