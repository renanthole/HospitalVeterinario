<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Cadastro de Raças</title>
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

        if(isset($_POST['Raca'])){
            $raca = $_POST['Raca'];
            $especie = $_POST['Especie'];
            $RacaSQL = $conexao->query("SELECT * FROM racas WHERE Nome = '$raca' AND IDEspecies = '$especie'");
            
            if(mysqli_num_rows($RacaSQL) >= 1){
                echo '
                <div class="container">
                    <div class="alert alert-danger" role="alert">
                        Raça já cadastrada!
                    </div>
                </div>
                ';
            }else{
            
                $conexao->query("INSERT INTO racas (IDEspecies, Nome) VALUES ('$especie', '$raca')");
            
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
    <h1 class="mt-4">Cadastro de Raças</h1>

    <form action="#" method="POST">

        <div class="form-row">
            <div class="col-md-6 mb-4">
                <input type="text" name="Raca" class="form-control" placeholder="Raça">
            </div>
            <div class="col-mb-6 md-4">
                <select name="Especie" id="" class="form-control">
                <?php
                $EspecieSQL = $conexao->query("SELECT * FROM especies");
                while($Especie = mysqli_fetch_array($EspecieSQL)){
                echo '  <option value="'.$Especie['ID'].'">'.$Especie['Nome'].'</option>';
                }
                ?>
                </select>
            </div>
        </div>

        <button class="btn btn-primary">Cadastrar</button>
        <a href="./racas.php" class="btn btn-secondary">Cancelar</a>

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