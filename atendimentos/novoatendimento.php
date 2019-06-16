<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Novo Atendimento</title>
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/simple-sidebar.css" rel="stylesheet">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <script type="text/javascript" src="../js/jquery-1.4.2.js"></script>
  <script type='text/javascript' src="../js/jquery.autocomplete.js"></script>
  <script type='text/javascript' src="../js/completecliente.js"></script>
  <script type='text/javascript' src="../js/completeanimal.js"></script>
  <script type='text/javascript' src="../js/completemedico.js"></script>
  <script type='text/javascript' src="../js/autocompletes.js"></script>
  <link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>-->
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
        <h1 class="mt-4">Novo Atendimento</h1>
        <hr>
        <form action="novoatendimento_funcao.php" method="POST">

        <h4>Cliente</h4>
            <div class="form-row">
              <div class="col-md-2 mb-4">
                  <label for="">ID:</label>
                  <input type="text" class="form-control" id="inputIDCliente" name="IDCliente" placeholder="" readonly>
              </div>
              <div class="col-md-6 mb-4">
                  <label for="">Nome:</label>
                  <input type="text" class="form-control" id="inputNome" name="NomeCliente" placeholder="">
              </div> 
              <div class="col-md-4 mb-4">
                  <label for="">CPF:</label>
                  <input type="text" class="form-control" name="CPFCliente" placeholder="">
              </div> 
            </div>

            <h4>Animal</h4>
            <div class="form-row">
              <div class="col-md-2 mb-4">
                <label for="">ID:</label>
                <input type="text" class="form-control" name="IDAnimal" placeholder="" readonly>
              </div>
              <div class="col-md-6 mb-4">
                  <label for="">Nome:</label>
                  <input type="text" class="form-control" id="inputAnimal" name="NomeAnimal" placeholder="">
              </div> 
              <div class="col-md-2 mb-4">
                  <label for="">Espécie:</label>
                  <input type="text" class="form-control" name="EspecieAnimal" placeholder="" readonly>
              </div> 
              <div class="col-md-2 mb-4">
                  <label for="">Raça:</label>
                  <input type="text" class="form-control" name="RacaAnimal" placeholder="" readonly>
              </div> 
            </div>

        <hr>

        <div class="form-row">
          <div class="col-md-3 mb-4">
            <label for="">Atendimento:</label>
            <select name="TipoAtendimento" class="form-control">
            <?php

              $AtendimentosSQL = $conexao->query("SELECT * FROM tipoatendimento ORDER BY Nome");

              while($Atendimento = mysqli_fetch_array($AtendimentosSQL)){
                echo '<option value="'.$Atendimento['ID'].'">'.$Atendimento['Nome'].'</option>';
              }
            
            ?>
            </select>
            <div>
              <label for="">ID:</label>
              <input type="text" name="IDMedico" class="form-control" readonly>
            </div>
          </div>
        </div>
        <div class="form-row">
          <div class="col-md-2 mb-4">
            <label for="">CRMV:</label>
            <input type="text" name="CRMVMedico" class="form-control" readonly>
          </div>
          <div class="col-md-6 mb-4">
            <label for="">Médico Veterinário:</label>
            <input type="text" id="inputMedico" name="NomeMedico" class="form-control">
          </div>
          <div class="col-md-4 mb-4">
            <label for="">Leito:</label>
            <input type="text" name="Leito" class="form-control">
          </div>
        </div>

        <button class="btn btn-primary">Salvar</button>
        <a href="./atendimentos.php" class="btn btn-secondary">Cancelar</a>
        </form>
      </div>
    </div>
    <!-- /#page-content-wrapper -->

  </div>
  <!-- /#wrapper -->

  <!--<script src="vendor/jquery/jquery.min.js"></script>-->
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <script>
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });
  </script>

</body>

</html>
