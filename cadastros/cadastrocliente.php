<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Cadastro</title>
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/simple-sidebar.css" rel="stylesheet">

  <script
    src="https://code.jquery.com/jquery-3.2.1.min.js"
    integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4="
    crossorigin="anonymous">
  </script>

  <script src="../js/consultacep.js"></script>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>

  <script type="text/javascript">
    $("#telefone").mask("(00) 0000-0000");
    $("#celular").mask("(00) 00000-0000");
    $('#cpf').mask("000.000.000-00");
    
    </script>

</head>

<body>

  <div class="d-flex" id="wrapper">

    <?php
        require('./menulateral.php');
    ?>
    
    <div id="page-content-wrapper">

      <?php
        require('./cabecalho.php');
        if(isset($_POST['cpf'])){
          $usuario = $_COOKIE['login'];
          $nome = $_POST['Nome'];
          $nascimento = $_POST['DataNascimento'];
          $celular = $_POST['Celular'];
          $telefone = $_POST['Telefone'];
          $email = $_POST['Email'];
          $cpf = $_POST['CPF'];
          $rg = $_POST['RG'];
          $cep = $_POST['CEP'];
          $rua = $_POST['Rua'];
          $bairro = $_POST['Bairro'];
          $numero = $_POST['Numero'];
          $cidade = $_POST['Cidade'];
          $estado = $_POST['Estado'];
          $ConsultaSQL = $conexao->query("SELECT * FROM clientes WHERE CPF = '$cpf' OR RG = '$rg'");
          if(mysqli_num_rows($ConsultaSQL)>=1){
            echo '
            <div class="container">
                <div class="alert alert-danger" role="alert">
                    Cliente já cadastrado!
                </div>
            </div>
            ';
          }else{
            $conexao->query(
            "INSERT INTO clientes
             (Nome, DataNascimento, Celular, Telefone, Email, CPF, RG, CEP, Rua, Bairro, Numero, Cidade, Estado, Ativo, DataCadastro, UsuarioCadastro)
             VALUES
             ('$nome', '$nascimento', '$celular', '$telefone', '$email', '$cpf', '$rg', '$cep', '$rua', '$bairro', '$numero', '$cidade', '$estado', 1, NOW(), '$usuario')");
             echo '
             <div class="container">
                 <div class="alert alert-success" role="alert">
                     Salvo com sucesso!
                 </div>
             </div>
             ';
          }
        }
      ?>

      <div class="container-fluid">
        <h1 class="mt-4">Novo Cliente</h1>

        <form action="#" method="POST">
          <div class="form-row">
            <div class="col-md-6 mb-3">
              <label for="validationDefault01">Nome</label>
              <input type="text" class="form-control" name="Nome" id="validationDefault01" placeholder="Nome" required>
            </div>
            <div class="col-md-4 mb-3">
              <label for="">Data de Nascimento</label>
              <input type="date" class="form-control" name="DataNascimento" required>
            </div>
          </div>
          <div class="form-row">
            <div class="col-md-3 mb-3">
              <label for="validationDefault01">Celular</label>
              <input type="text" class="form-control" name="Celular" id="celular" placeholder="Celular">
            </div>
            <div class="col-md-3 mb-3">
              <label for="validationDefault02">Telefone</label>
              <input type="text" class="form-control" name="Telefone" id="telefone" placeholder="Telefone">
            </div>
            <div class="col-md-4 mb-3">
              <label for="">Email</label>
              <input type="email" class="form-control" name="Email" placeholder="Email" required>
            </div>
          </div>
          <div class="form-row">
            <div class="col-md-4 mb-3">
              <label for="validationDefault01">CPF</label>
              <input type="text" class="form-control" name="CPF" id="cpf" placeholder="CPF" required>
            </div>
            <div class="col-md-4 mb-3">
              <label for="validationDefault02">RG</label>
              <input type="text" class="form-control" name="RG" id="rg" placeholder="RG" required>
            </div>
          </div>
          <div class="form-row">
            <div class="col-md-2 mb-3">
              <label for="validationDefault05">CEP</label>
              <input type="text" class="form-control" name="CEP" id="cep" placeholder="CEP">
            </div>
            <div class="col-md-4 mb-3">
              <label for="validationDefault03">Rua</label>
              <input type="text" class="form-control" name="Rua" id="rua" placeholder="Rua" required>
            </div>
            <div class="col-md-4 mb-3">
              <label for="validationDefault03">Bairro</label>
              <input type="text" class="form-control" name="Bairro" id="bairro" placeholder="Bairro" required>
            </div>
            <div class="col-md-2 mb-3">
              <label for="validationDefault03">Numero</label>
              <input type="text" class="form-control" name="Numero" id="validationDefault03" placeholder="Numero" required>
            </div>
            <div class="col-md-4 mb-3">
              <label for="validationDefault03">Cidade</label>
              <input type="text" class="form-control" name="Cidade" id="cidade" placeholder="Cidade" required>
            </div>
            <div class="col-md-4 mb-3">
              <label for="validationDefault04">Estado</label>
              <input type="text" class="form-control" name="Estado" id="uf" placeholder="Estado" required>
            </div>
          </div>

          <button class="btn btn-primary" type="submit">Cadastrar Cliente</button>
          <a href="./cadastros.php" class="btn btn-secondary">Voltar</a>

        </form>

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
    /*function muda(el, id) {
      document.getElementById(id).disabled = !el.checked;
    }*/
  </script>

</body>

</html>
