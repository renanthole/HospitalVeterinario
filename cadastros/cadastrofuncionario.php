<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Funcionário</title>
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/simple-sidebar.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>

  <script
    src="https://code.jquery.com/jquery-3.2.1.min.js"
    integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4="
    crossorigin="anonymous">
  </script>

  <script src="../js/consultacep.js"></script>

    <script type="text/javascript">
        $("#telefone").mask("(00) 0000-0000");
        $("#cep").mask("00000-000");
        $("#celular").mask("(00) 00000-0000");
        $('#cpf').mask("000.000.000-00");
        $('#rg').mask("00.000.000-0");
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

            if(isset($_POST['Perfil'])){
                $Perfil = $_POST['Perfil'];
                $CRMV = $_POST['CRMV'];
                $Nome = $_POST['Nome'];
                $CPF = $_POST['CPF'];
                $RG = $_POST['RG'];
                $DataNascimento = $_POST['DataNascimento'];
                $CEP = $_POST['CEP'];
                $Rua = $_POST['Rua'];
                $Bairro = $_POST['Bairro'];
                $Numero = $_POST['Numero'];
                $Cidade = $_POST['Cidade'];
                $Estado = $_POST['Estado'];
                $DataContratacao = $_POST['DataContratacao'];
                $Celular = $_POST['Celular'];
                $Telefone = $_POST['Telefone'];
                $Email = $_POST['Email'];
                $Usuario = $_COOKIE['login'];

                $Verifica = $conexao->query("SELECT * FROM funcionarios WHERE CPF = '$CPF' OR RG = '$RG'");

                if(mysqli_num_rows($ConsultaSQL)>=1){
                    echo '
                    <div class="container">
                        <div class="alert alert-danger" role="alert">
                            Espécie já cadastrado!
                        </div>
                    </div>
                    ';
                }else{
                
                    $conexao->query(
                        "INSERT INTO `funcionarios`
                        (`IDTipoFuncionarios`, `IDEmpresas`, `CRMV`, `Nome`, `DataNascimento`, `Celular`, `Telefone`, `Email`, `CPF`, `RG`, `CEP`, `Rua`, `Bairro`, `Numero`, `Cidade`, `Estado`, `DataContratacao`, `Ativo`, `DataCadastro`, `UsuarioCadastro`) 
                        VALUES
                        ('$Perfil', 1, '$CRMV', '$Nome', '$DataNascimento', '$Celular', '$Telefone', '$Email', '$CPF', '$RG', '$CEP', '$Rua', '$Bairro', '$Numero', '$Cidade', '$Estado', '$DataContratacao', 1, NOW(), '$Usuario')
                        ");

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
        <h1 class="mt-4">Cadastro Funcionários</h1>

        <form action="#" method="POST">

            <div class="form-row">
                <div class="col-md-3 mb-4">
                    <label for="">Perfil:</label>
                    <select name="Perfil" id="" class="form-control">
                    <?php

                        $FuncionarioSQL = $conexao->query("SELECT * FROM TipoFuncionarios ORDER BY Nome ASC");

                        while($Funcionario = mysqli_fetch_array($FuncionarioSQL)){
                            echo '<option value="'.$Funcionario['ID'].'">'.$Funcionario['Nome'].'</option>';
                        }

                    ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-10 mb-4">
                    <label for="">Nome:</label>
                    <input type="text" name="Nome" class="form-control" placeholder="">
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-3 mb-4">
                    <label for="">CPF:</label>
                    <input type="text" id="cpf" name="CPF" class="form-control" placeholder="">
                </div>
                <div class="col-md-3 mb-4">
                    <label for="">RG:</label>
                    <input type="text" id="rg" name="RG" class="form-control" placeholder="">
                </div>
                <div class="col-md-4 mb-4">
                    <label for="">Data de Nascimento:</label>
                    <input type="date" name="DataNascimento" class="form-control">
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-2 mb-4">
                    <label for="">CEP:</label>
                    <input type="text" name="CEP" id="cep" class="form-control">
                </div>
                <div class="col-md-6 mb-4">
                    <label for="">Rua:</label>
                    <input type="text" name="Rua" id="rua" class="form-control">
                </div>
                <div class="col-md-2 mb-4">
                    <label for="">Número:</label>
                    <input type="text" name="Numero" class="form-control">
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-3 mb-4">
                    <label for="">Bairro:</label>
                    <input type="text" name="Bairro" id="bairro" class="form-control">
                </div>
                <div class="col-md-5 mb-4">
                    <label for="">Cidade:</label>
                    <input type="text" name="Cidade" id="cidade" class="form-control">
                </div>
                <div class="col-md-2 mb-4">
                    <label for="">UF:</label>
                    <input type="text" name="Estado" id="uf" class="form-control">
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-2 mb-4">
                    <label for="">Data de Contratação:</label>
                    <input type="date" name="DataContratacao" class="form-control">
                </div>
                <div class="col-md-2 mb-4">
                    <label for="">Celular:</label>
                    <input type="text" id="celular" name="Celular" class="form-control">
                </div>
                <div class="col-md-2 mb-4">
                    <label for="">Telefone:</label>
                    <input type="text" id="telefone" name="Telefone" class="form-control">
                </div>
                <div class="col-md-4 mb-4">
                    <label for="">Email:</label>
                    <input type="email" id="" name="Email" class="form-control">
                </div>
            </div>

            <button class="btn btn-primary">Cadastrar</button>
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
  </script>

</body>

</html>
