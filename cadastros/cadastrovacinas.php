<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Nova vacina</title>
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
        <h1 class="mt-4">Nova Vacina</h1>

        <form action="./cadastrovacinas_funcao.php" method="POST">
            <div class="form-row">
                <div class="col-md-10 mb-4">
                    <label for="">Nome:</label>
                    <input type="text" name="Nome" class="form-control" placeholder="Nome" required>
                </div>
                <div class="col-md-10 mb-4">
                    <label for="">Descrição:</label>
                    <textarea name="Descricao" class="form-control" cols="30" rows="3"></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-4 mb-4">
                    <label for="">Quantidade de Doses:</label>
                    <input type="text" name="NumeroDoses" class="form-control" placeholder="Doses">
                </div>
                <div class="col-md-4 mb-4">
                    <label for="">Tipo de Intervalo:</label>
                    <select name="TipoIntervalo" class="form-control">
                        <option value="Horas">Horas</option>
                        <option value="Dias">Dias</option>
                        <option value="Mes">Mês</option>
                    </select>
                </div>
                <div class="col-md-2 mb-4">
                    <label for="">Intervalo:</label>
                    <input type="text" name="Intervalo" class="form-control" placeholder="Intervalo">
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-4 mb-4">
                    <label for="">Revacinação Anual:</label>
                    <select name="Revacinacao" class="form-control">
                        <option value="0">Não</option>
                        <option value="1">Sim</option>
                    </select>
                </div>
            </div>
            <button class="btn btn-primary">Cadastrar</button>
            <a href="./vacinas.php" class="btn btn-secondary">Voltar</a>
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
