<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Novo Medicamento</title>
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

            if(isset($_POST['Unidade'])){
                $tipo = $_POST['TipoDeUso'];
                $nome = $_POST['Nome'];
                $unidade = $_POST['Unidade'];
                $descricao = $_POST['Descricao'];
                $posologia = $_POST['Posologia'];
                $custo = $_POST['Custo'];
                $venda = $_POST['PrecoVenda'];
                $login = $_COOKIE['login'];

                $Usuario = mysqli_fetch_array($conexao->query("SELECT * FROM usuarios WHERE Email = '$login'"));
                $IDUsuario = $Usuario['ID'];
                $conexao->query("INSERT INTO 
                medicamentos 
                (`IDTipoUso`, `Nome`, `Descricao`, `IDUnidades`, `Posologia`, `Custo`, `PrecoVenda`, `DataInclusao`, `IDUsuarios`, `Ativo`) 
                VALUES 
                ('$tipo', '$nome', '$descricao', '$unidade', '$posologia', '$custo', '$venda', NOW(), '$IDUsuario', 1)");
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
        <h1 class="mt-4">Novo Medicamento</h1>

        <hr>

        <form action="#" method="POST">
        
            <div class="form-row">
                <div class="col-md-2 mb-4">
                    <label for="">Tipo de uso:</label>
                    <select name="TipoDeUso" id="" class="form-control">
                        <?php
                            $TiposDeUsoSLQ = $conexao->query("SELECT * FROM tiposdeuso");

                            while($TiposDeUso = mysqli_fetch_array($TiposDeUsoSLQ)){
                                echo '<option value="'.$TiposDeUso['ID'].'">'.$TiposDeUso['Nome'].'</option>';
                            }

                        ?>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <label for="">Nome:</label>
                    <input type="text" name="Nome" class="form-control" placeholder="Nome" required>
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
                <div class="col-md-10 mb-4">
                    <label for="">Descrição:</label>
                    <textarea name="Descricao" class="form-control" cols="30" rows="3"></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-10 mb-4">
                    <label for="">Posologia:</label>
                    <textarea name="Posologia" class="form-control" cols="30" rows="3"></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-3 mb-4">
                    <label for="">Custo:</label>
                    <input type="number" name="Custo" class="form-control" min="0" step="any" placeholder="Custo" required>
                </div>
                <div class="col-md-3 mb-4">
                    <label for="">Preço de Venda:</label>
                    <input type="number" name="PrecoVenda" class="form-control" min="0" step="any" placeholder="Preço de Venda" required>
                </div>
            </div>
            <button class="btn btn-primary">Cadastrar</button>
            <a href="./medicamentos.php" class="btn btn-secondary">Cancelar</a>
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
