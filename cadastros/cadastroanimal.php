<html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Novo Animal</title>
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="../css/simple-sidebar.css" rel="stylesheet" />

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <script type="text/javascript" src="../js/jquery-1.4.2.js"></script>
  <script type='text/javascript' src="../js/jquery.autocomplete.js"></script>
  <script type='text/javascript' src="../js/completecliente.js"></script>
  <script type='text/javascript' src="../js/completeraca.js"></script>
  <script type='text/javascript' src="../js/autocompletes.js"></script>
  <link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />
  <script language="JavaScript" type="text/javascript" src="../MascaraValidacao.js"></script>

</head>

<body>

  <div class="d-flex" id="wrapper">

    <?php
        require('./menulateral.php');
    ?>
    
    <div id="page-content-wrapper">

        <?php
        require('./cabecalho.php');

        if(isset($_POST['IDCliente'])){

          $usuario = $_COOKIE['login'];
          $idcliente = $_POST['IDCliente'];
          $especie = $_POST['Especie'];
          $nome = $_POST['Nome'];
          $datanascimento = $_POST['DataNascimento'];
          $porte = $_POST['Porte'];
          $raca = $_POST['IDRaca'];
          $peso = $_POST['Peso'];
          $sexo = $_POST['Sexo'];
          $castrado = $_POST['Castrado'];

          $conexao->query("INSERT INTO animais 
          (IDClientes, IDEspecies, IDRacas, IDPortes, Nome, DataNascimento, Peso, Sexo, Castrado, Obito, DataCadastro, UsuarioCadastro, Ativo)
          VALUES
          ('$idcliente', '$especie', '$raca', '$porte', '$nome', '$datanascimento', '$peso', '$sexo', '$castrado', 0, NOW(), '$usuario', 1)");

          echo '
          <div class="container">
              <div class="alert alert-success" role="alert">
                  Salvo com sucesso!
              </div>
          </div>
          ';

        }
        ?>

      <div class="container-fluid">
        <h1 class="mt-4">Cadastrar Animal</h1>

        
        <form action="#" method="POST">
        <h4 class="mt-4">Dados do Cliente</h4>
        <div class="form-row">
            <div class="col-md-2 mb-3">
                <input type="text" id="disabledInput" name="IDCliente" class="form-control" placeholder="ID" readonly>
            </div>
            <div class="col-md-8 mb-3">
                <input type="text" name="NomeCliente" id="inputNome" class="form-control" placeholder="Nome">
            </div>
            <div class="col-md-3 mb-3">
                <input type="text" name="CPFCliente" class="form-control" id="inputCPF" placeholder="CPF">
            </div>
        </div>
        <h4 class="mt-4">Dados do Animal</h4>
        <div class="form-row">
          <div class="col-md-6 mb-3">
            <label for="validationDefault01">Nome</label>
            <input type="text" class="form-control" name="Nome" id="validationDefault01" placeholder="" required>
          </div>
          <div class="col-md-4 mb-3">
            <label for="">Data de Nascimento</label>
            <input type="date" class="form-control" name="DataNascimento" required>
          </div>
        </div>
        <div class="form-row">
        <div class="col-md-2 mb-3">
            <label for="validationDefault01">Espécie</label>
            <select name="Especie" id="" class="form-control">
                  <?php

                  $TipoSQL = $conexao->query("SELECT * FROM especies ORDER BY Nome ASC");

                  while($Tipo = mysqli_fetch_array($TipoSQL)){
                    echo '<option value="'.$Tipo['ID'].'">'.$Tipo['Nome'].'</option>';
                  }
                  ?>
              </select>            
          </div>
          <div class="col-md-2 mb-3">
            <label for="validationDefault01">Porte</label>
            <select name="Porte" class="form-control" id="">
              <?php

              $PorteSQL = $conexao->query("SELECT * FROM portes");

              while($Porte = mysqli_fetch_array($PorteSQL)){
                echo '<option value="'.$Porte['ID'].'">'.$Porte['Nome'].'</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-4 mb-3">
            <label for="validationDefault02">Raça</label>
            <input type="text" class="form-control" name="Raca" id="inputRaca" placeholder="" required>
            <div class="invisible">
              <input type="text" class="form-control" name="IDRaca" id="" placeholder="" required>
            </div>
          </div>
          <div class="col-md-2 mb-3">
            <label for="">Peso</label>
            <input type="text" class="form-control" name="Peso" required>
          </div>
        </div>
        <div class="form-row">
          <div class="col-md-2 mb-3">
            <label for="validationDefault01">Sexo</label>
            <select name="Sexo" id="" class="form-control">
                  <option value="0">Fêmea</option>
                  <option value="1">Macho</option>
              </select>
          </div>
          <div class="col-md-1 mb-3">
              <label for="validationDefault01">Castrado</label>
              <select name="Castrado" id="" class="form-control">
                  <option value="0">Não</option>
                  <option value="1">Sim</option>
              </select>
          </div>
        </div>

        <button class="btn btn-primary" type="submit">Cadastrar Animal</button>
        <a href="./cadastros.php" class="btn btn-secondary">Voltar</a>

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
