<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Ficha Clínica</title>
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
        <h1 class="mt-4">Ficha Clínica</h1>

        <div class="row">
          <div class="col-sm">
            Horario Entrada
          </div>
          <div class="col-sm">
            Horario Saída
          </div>
          <div class="col-sm">
            Senha:
          </div>
        </div><br />

        <div class="row">
          <div class="col-sm">
            Proprietario:
          </div>
          <div class="col-sm">
            <input type="text" class="form-control" placeholder="Nome">
          </div>
          <div class="col-sm">
            <input type="text" class="form-control" placeholder="Celular">
          </div>
        </div><br />

        
        <div class="row">
          <div class="col-sm">
            Animal:
          </div>
          <div class="col-sm">
            <input type="text" class="form-control" placeholder="Nome">
          </div>
          <div class="col-sm">
            
          </div>
        </div>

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
