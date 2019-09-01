<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Exames</title>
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
    <h1 class="mt-4">Exames</h1>

    <a href="./cadastroespecies.php">Novo Exame</a>

    <?php

        $ExamesSQL = $conexao->query("SELECT * FROM exames") or die("Erro");

        echo '
        <table class="table">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Espécie</th>
              </tr>
            </thead>
            <tbody>';

            while($Exames = mysqli_fetch_array($ExamesSQL)){

        echo '
              <tr>
                <th scope="row">'.$Exames['ID'].'</th>
                <td>'.$Exames['Nome'].'</td>';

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