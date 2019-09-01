<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Vacinas</title>
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/simple-sidebar.css" rel="stylesheet">

</head>

<body>

        <?php
            require('./cabecalho.php');
        ?>

      <div class="container-fluid">
        <h1 class="mt-4">Vacinas</h1>

        <a href="./cadastrovacinas.php">Nova Vacina</a>

<?php

    $VacinasSQL = $conexao->query("SELECT * FROM vacinas") or die("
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

        while($Vacinas = mysqli_fetch_array($VacinasSQL)){

    echo '
          <tr>
            <th scope="row">'.$Vacinas['ID'].'</th>
            <td>'.$Vacinas['Nome'].'</td>
            <td>'.$Vacinas['IntervaloDoses'].' '.$Vacinas['TipoIntervaloVacinas'].'</td>
            <td>'.$Vacinas['NumeroDoses'].'</td>';

        }
    echo '
        </tbody>
    </table>
    ';

?>
      </div>


</body>

</html>
