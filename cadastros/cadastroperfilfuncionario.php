<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Novo perfil</title>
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
            $nome = $_POST['Nome'];

            if($_POST['ID'] != NULL){
                $ID = $_POST['ID'];
                $conexao->query("UPDATE `tipofuncionarios` SET `Nome`='$nome' WHERE ID = '$ID'");
            
                echo '
                <div class="container">
                    <div class="alert alert-success" role="alert">
                        Alterado com sucesso!
                    </div>
                </div>
                ';
            
            }else{
            
                $Verifica = $conexao->query("SELECT * FROM tipofuncionarios WHERE Nome = '$nome'");
            
                if(mysqli_num_rows($Verifica)>=1){
                    echo '
                    <div class="container">
                        <div class="alert alert-danger" role="alert">
                            Perfil já cadastrado!
                        </div>
                    </div>
                    ';
                }else{
                    $conexao->query("INSERT INTO tipofuncionarios (Nome, Ativo) VALUES ('$nome', 1)") or die("Ops, algo deu errado.");
                    echo '
                    <div class="container">
                        <div class="alert alert-success" role="alert">
                            Salvo com sucesso!
                        </div>
                    </div>
                    ';
                }
            }
        }
    ?>

  <div class="container-fluid">
    <h1 class="mt-4">Novo Perfil</h1>

    <form action="#" method="POST">
        <div class="form-row">
            <div class="col-md-6 mb-4">
                <label for="">Nome:</label>
                <input type="text" name="Nome" class="form-control" placeholder="" value="<?php echo isset($_GET['Altera']) == NULL ? "" : $_GET['Altera']?>">
            </div>
        </div>
        <button class="btn btn-primary">Cadastro</button>
        <a href="./perfilfuncionario.php" class="btn btn-secondary">Cancelar</a>
            <div class="invisible">
                <label for="">ID:</label>
                <input type="text" name="ID" id="invisible" class="form-control" placeholder="" value="<?php echo isset($_GET['ID']) == NULL ? "" : $_GET['ID']?>">
            </div>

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