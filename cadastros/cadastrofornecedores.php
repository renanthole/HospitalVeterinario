<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Novo fornecedor</title>
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/simple-sidebar.css" rel="stylesheet">

  <script
    src="https://code.jquery.com/jquery-3.2.1.min.js"
    integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4="
    crossorigin="anonymous">
  </script>

  <script src="../js/consultacep.js"></script>

</head>

<body>

  <div class="d-flex" id="wrapper">

    <?php
        require('./menulateral.php');
    ?>
    
    <div id="page-content-wrapper">

        <?php
            require('./cabecalho.php');

            if(isset($_POST['RazaoSocial'])){
                $tipofornecedor = $_POST['TipoFornecedor'];
                $nomefantasia = $_POST['NomeFantasia'];
                $razaosocial = $_POST['RazaoSocial'];
                $cpfcnpj = $_POST['CPFCNPJ'];
                $rgie = $_POST['RGInscricaoEstadual'];
                $telefone = $_POST['Telefone'];
                $fax = $_POST['Fax'];
                $cep = $_POST['CEP'];
                $rua = $_POST['Rua'];
                $numero = $_POST['Numero'];
                $bairro = $_POST['Bairro'];
                $cidade = $_POST['Cidade'];
                $uf = $_POST['Estado'];
                $complemento = $_POST['Complemento'];
                $email = $_POST['Email'];
                $observacao = $_POST['Observacao'];
                $login = $_COOKIE["login"];

                    $Usuario = mysqli_fetch_array($conexao->query("SELECT * FROM usuarios WHERE Email = '$login'"));
                    $IDUsuario = $Usuario['ID'];

                    $Verifica = $conexao->query("SELECT * FROM fornecedores WHERE CPFCNPJ = '$cpfcnpj'");

                    if(mysqli_num_rows($Verifica) >= 1){
                        echo '
                        <div class="container">
                            <div class="alert alert-danger" role="alert">
                                Fornecedor já cadastrado!
                            </div>
                        </div>
                        ';
                    }else{  
                        $conexao->query("INSERT INTO fornecedores 
                        (`TipoFornecedor`, `NomeFantasia`, `RazaoSocial`, `CPFCNPJ`, `RGIE`, `Rua`, `Numero`, `Complemento`, `Bairro`, `Cidade`, `UF`, `Cep`, `Telefone`, `Fax`, `Email`, `Observacao`, `DataInclusao`, `UsuarioInclusao`, `Ativo`) 
                        VALUES 
                        ('$tipofornecedor', '$nomefantasia', '$razaosocial', '$cpfcnpj', '$rgie', '$rua', '$numero', '$complemento', '$bairro', '$cidade', '$uf', '$cep', '$telefone', '$fax', '$email', '$observacao', NOW(), '$IDUsuario', 1)");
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
        <h1 class="mt-4">Novo Fornecedor</h1>

        <hr>
    <form action="#" method="POST">

        <div class="form-row">
            <div class="col-md-3 mb-4">
                <label for="">Tipo de Fornecedor:</label>
                <select name="TipoFornecedor" class="form-control">
                    <option value="0">Pessoa Fisica</option>
                    <option value="1">Pessoa Juridica</option>
                </select>
            </div>
        </div>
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
                <label for="">CPF ou CNPJ:</label>
                <input type="text" name="CPFCNPJ" class="form-control text-uppercase" placeholder="CPF/CNPJ" required>
            </div>
            <div class="col-md-2 mb-4">
                <label for="">RG ou IE:</label>
                <input type="text" name="RGInscricaoEstadual" class="form-control text-uppercase" placeholder="RG/IE">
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
                <input type="text" name="CEP" class="form-control text-uppercase" id="cep" placeholder="CEP">
            </div>
            <div class="col-md-6 mb-4">
                <label for="">Rua:</label>
                <input type="text" name="Rua" class="form-control text-uppercase" id="rua" placeholder="Rua" required>
            </div>
            <div class="col-md-2 mb-4">
                <label for="">Número:</label>
                <input type="text" name="Numero" class="form-control text-uppercase" placeholder="Número">
            </div>
        </div>
        <div class="form-row">
            <div class="col-md-3 mb-4">
                <label for="">Bairro:</label>
                <input type="text" name="Bairro" class="form-control text-uppercase" id="bairro" placeholder="Bairro" required>
            </div>
            <div class="col-md-4 mb-4">
                <label for="">Cidade:</label>
                <input type="text" name="Cidade" class="form-control text-uppercase" id="cidade" placeholder="Cidade" required>
            </div>
            <div class="col-md-2 mb-4">
                <label for="">UF:</label>
                <input type="text" name="Estado" class="form-control text-uppercase" id="uf" placeholder="UF" required>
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
        <a href="./fornecedores.php" class="btn btn-secondary">Cancelar</a>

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
