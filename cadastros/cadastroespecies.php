<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<?php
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
        <div class="row">
            <div class="col-md-3 mb-4">
                <input type="text" name="Nome" class="form-control" placeholder="Nome da Espécie">
            </div>
        </div><br />
        <button class="btn btn-primary">Cadastro <i class="glyphicon glyphicon-floppy-disk"></i></button>
        <a href="./especies.php" class="btn btn-secondary">Cancelar</a>
    </form>
  </div>
  <?php require('./rodape.php'); ?>
