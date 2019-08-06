<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Novo Produto</title>
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/simple-sidebar.css" rel="stylesheet">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <script type="text/javascript" src="../js/jquery-1.4.2.js"></script>
  <script type='text/javascript' src="../js/jquery.autocomplete.js"></script>
  <script type='text/javascript' src="../js/completeraca.js"></script>
  <script type='text/javascript' src="../js/autocompletes.js"></script>
  <script type='text/javascript' src="../js/completefornecedor.js"></script>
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

            if(isset($_POST['Nome'])){
                $tipoanimais = $_POST['TipoAnimais'];
                $unidades = $_POST['Unidade'];
                $nome = $_POST['Nome'];
                $codigobarras = $_POST['CodigoBarras'];
                $descricao = $_POST['Descricao'];
                $fornecador = $_POST['IDFornecedor'];
                $custo = $_POST['Custo'];
                $venda = $_POST['PrecoVenda'];
                $peso = $_POST['Peso'];
                $email = $_COOKIE['login'];
        
                $Usuario = mysqli_fetch_array($conexao->query("SELECT * FROM usuarios WHERE Email = '$email'"));
                $IDUsuario = $Usuario['ID'];
        
                $conexao->query("INSERT INTO 
                produtos 
                (`IDUsuario`, `IDFornecedor`, `IDTipoanimais`, `IDUnidades`, `Nome`, `CodigoBarras`, `Descricao`, `Custo`, `PrecoVenda`, `Peso`, `Ativo`, `DataInclusao`)
                 VALUES ('$IDUsuario', '$fornecador', '$tipoanimais', '$unidades', '$nome', '$codigobarras', '$descricao', '$custo', '$venda', '$peso', 1, NOW())");
        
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
        <h1 class="mt-4">Novo Produto</h1>

        <hr>

        <form action="#" method="POST">
        
            <div class="form-row">
                <div class="col-md-2 mb-4">
                    <label for="">Uso animal:</label>
                    <select name="TipoAnimais" id="" class="form-control">
                    <option value="null"></option>
                        <?php
                            $AnimaisSLQ = $conexao->query("SELECT * FROM tipoanimais");

                            while($Animais = mysqli_fetch_array($AnimaisSLQ)){
                                echo '<option value="'.$Animais['ID'].'">'.$Animais['Nome'].'</option>';
                            }

                        ?>
                    </select>
                </div>
                <div class="col-md-2 mb-4">
                    <label for="">Unidade:</label>
                    <select name="Unidade" id="" class="form-control">
                        <?php
                            $UnidadesSLQ = $conexao->query("SELECT * FROM unidades");

                            while($Unidades = mysqli_fetch_array($UnidadesSLQ)){
                                echo '<option value="'.$Unidades['ID'].'">'.$Unidades['Nome'].'</option>';
                            }

                        ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-6 mb-4">
                    <label for="">Nome:</label>
                    <input type="text" name="Nome" class="form-control" placeholder="Nome" required>
                </div>
                <div class="col-md-4 mb-4">
                    <label for="">Código de Barras:</label>
                    <input type="text" name="CodigoBarras" class="form-control" placeholder="Código de Barras" required>
                </div>
                <div class="col-md-10 mb-4">
                    <label for="">Descrição:</label>
                    <textarea name="Descricao" class="form-control" cols="30" rows="3"></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-2 mb-3">
                    <label for="">ID:</label>
                    <input type="text" id="disabledInput" name="IDFornecedor" class="form-control" placeholder="ID" readonly>
                </div>
                <div class="col-md-8 mb-4">
                    <label for="">Fornecedor:</label>
                    <input type="text" name="NomeFornecedor" id="inputFornecedor" class="form-control" placeholder="Nome">
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-3 mb-4">
                    <label for="">Custo:</label>
                    <input type="number" name="Custo" class="form-control" min="0" step="any" placeholder="Custo" required>
                </div>
                <div class="col-md-4 mb-4">
                    <label for="">Preço de Venda:</label>
                    <input type="number" name="PrecoVenda" class="form-control" min="0" step="any" placeholder="Preço de Venda" required>
                </div>
                <div class="col-md-3 mb-4">
                    <label for="">Peso: (g)</label>
                    <input type="number" name="Peso" class="form-control" min="0" step="any" placeholder="Peso" required>
                </div>
            </div>
            
            <button class="btn btn-primary">Cadastrar</button>
            <a href="./produtos.php" class="btn btn-secondary">Cancelar</a>
        </form>

      </div>
    </div>
    <!-- /#page-content-wrapper -->

  </div>
  <!-- /#wrapper -->

  <!--<script src="../vendor/jquery/jquery.min.js"></script>-->
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <script>
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });
  </script>

</body>

</html>
