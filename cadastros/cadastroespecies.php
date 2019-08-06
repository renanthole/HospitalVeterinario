<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Cadastro de Espécies</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" media="screen" href="main.css" />
    <script src="main.js"></script>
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
            $especie = $_POST['Nome'];
            $EspecieSQL = $conexao->query("SELECT * FROM especies WHERE Nome = '$especie'");
            
            if(mysqli_num_rows($EspecieSQL) >= 1){
                echo '
                <div class="container">
                    <div class="alert alert-danger" role="alert">
                        Espécie já cadastrado!
                    </div>
                </div>
                ';
            }else{
                $conexao->query("INSERT INTO especies (Nome) VALUES ('$especie')");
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
    <h1 class="mt-4">Nova Espécie</h1>

    <form action="#" method="POST">

        <div class="form-row">
            <div class="col-md-6 mb-4">
                <input type="text" name="Nome" class="form-control" placeholder="Nome da Espécie">
            </div>
        </div>
        <button class="btn btn-primary">Cadastro</button>
        <a href="./especies.php" class="btn btn-secondary">Cancelar</a>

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