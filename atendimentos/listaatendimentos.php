<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Atendimentos</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>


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
        <h1 class="mt-4">Atendimentos</h1>
        <hr>
        <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#Urgencia">Urgência</a></li>
            <li><a data-toggle="tab" href="#Internacoes">Internações</a></li>
            <li><a data-toggle="tab" href="#Ambulatorio">Ambulatório</a></li>
        </ul>

        <div class="tab-content">
            <div id="Urgencia" class="tab-pane fade in active">
                <?php require("listaurgencia.php");?>
            </div>
    
            <div id="Internacoes" class="tab-pane fade">
              <?php require("listainternacao.php");?>
            </div>
    
            <div id="Ambulatorio" class="tab-pane fade">
              <?php require("listaambulatorio.php");?>
            </div>
        </div>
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