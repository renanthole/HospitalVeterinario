<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Raças</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" media="screen" href="main.css" />
    <script src="main.js"></script>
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
    <h1 class="mt-4">Raças</h1>

    <a href="./cadastroraca.php">Nova Raça</a>

    <?php

        $RacasSQL = $conexao->query("SELECT * FROM racas");

        echo '
        <table class="table">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Espécie</th>
                <th scope="col">Raça</th>
              </tr>
            </thead>
            <tbody>';

            while($Racas = mysqli_fetch_array($RacasSQL)){

                $IDRacas = $Racas['IDEspecies'];

                $Especie = mysqli_fetch_array($conexao->query("SELECT * FROM especies WHERE ID = '$IDRacas'"));
            
        echo '
              <tr>
                <th scope="row">'.$Racas['ID'].'</th>
                <td>'.$Especie['Nome'].'</td>
                <td>'.$Racas['Nome'].'</td>';
            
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