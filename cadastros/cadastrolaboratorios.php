<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Novo laboratorio</title>
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/simple-sidebar.css" rel="stylesheet">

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
        <h1 class="mt-4">Novo Laboratorio</h1>

        <hr>
    <form action="./cadastrolaboratorios_funcao.php" method="POST">

        <div class="form-row">
            <div class="col-md-5 mb-4">
                <label for="">Nome Fantasia:</label>
                <input type="text" name="NomeFantasia" class="form-control text-uppercase" placeholder="Nome Fantasia" required>
            </div>
            <div class="col-md-6 mb-4">
                <label for="">Razão Social:</label>
                <input type="text" name="RazaoSocial" class="form-control text-uppercase" placeholder="Razão Social" required>
            </div>
        </div>
        <div class="form-row">
            <div class="col-md-3 mb-4">
                <label for="">CNPJ:</label>
                <input type="text" name="CNPJ" class="form-control text-uppercase" placeholder="CNPJ" required>
            </div>
            <div class="col-md-2 mb-4">
                <label for="">Inscrição Estadual:</label>
                <input type="text" name="InscricaoEstadual" class="form-control text-uppercase" placeholder="Inscrição Estadual">
            </div>
            <div class="col-md-3 mb-4">
                <label for="">Telefone:</label>
                <input type="text" name="Telefone" class="form-control text-uppercase" placeholder="Telefone">
            </div>
            <div class="col-md-3 mb-4">
                <label for="">Fax:</label>
                <input type="text" name="Fax" class="form-control text-uppercase" placeholder="Fax">
            </div>
        </div>
        <div class="form-row">
            <div class="col-md-3 mb-4">
                <label for="">CEP:</label>
                <input type="text" name="CEP" class="form-control text-uppercase" placeholder="CEP">
            </div>
            <div class="col-md-6 mb-4">
                <label for="">Rua:</label>
                <input type="text" name="Rua" class="form-control text-uppercase" placeholder="Rua" required>
            </div>
            <div class="col-md-2 mb-4">
                <label for="">Número:</label>
                <input type="text" name="Numero" class="form-control text-uppercase" placeholder="Número">
            </div>
        </div>
        <div class="form-row">
            <div class="col-md-3 mb-4">
                <label for="">Bairro:</label>
                <input type="text" name="Bairro" class="form-control text-uppercase" placeholder="Bairro" required>
            </div>
            <div class="col-md-4 mb-4">
                <label for="">Cidade:</label>
                <input type="text" name="Cidade" class="form-control text-uppercase" placeholder="Cidade" required>
            </div>
            <div class="col-md-2 mb-4">
                <label for="">UF:</label>
                <input type="text" name="Estado" class="form-control text-uppercase" placeholder="UF" required>
            </div>
            <div class="col-md-2 mb-4">
                <label for="">Complemento:</label>
                <input type="text" name="Complemento" class="form-control text-uppercase" placeholder="Complemento">
            </div>
        </div>
        <div class="form-row">
            <div class="col-md-7 mb-4">
                <label for="">Email:</label>
                <input type="text" name="Email" class="form-control text-uppercase" placeholder="Email">
            </div>
        </div>
        <div class="form-row">
            <div class="col-md-11 mb-4">
                <label for="">Observação:</label>
                <textarea name="Observacao" class="form-control text-uppercase" cols="30" rows="5"></textarea>
            </div>
        </div>

        <button class="btn btn-primary">Cadastrar</button>
        <a href="./laboratorios.php" class="btn btn-secondary">Cancelar</a>

    </form>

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
