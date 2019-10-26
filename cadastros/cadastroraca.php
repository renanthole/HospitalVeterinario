<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>

<?php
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
        <div class="row">
            <div class="col-lg-4 md-4">
                <input type="text" name="Raca" class="form-control" placeholder="Raça">
            </div>
        </div><br />
        <div class="row">
            <div class="col-lg-4 md-4">
                <select name="Especie" id="" class="form-control">
                <?php
                $EspecieSQL = $conexao->query("SELECT * FROM especies");
                while($Especie = mysqli_fetch_array($EspecieSQL)){
                echo '  <option value="'.$Especie['ID'].'">'.$Especie['Nome'].'</option>';
                }
                ?>
                </select>
            </div>
        </div><br />
        <button class="btn btn-primary">Cadastrar</button>
        <a href="./racas.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
<?php require('./rodape.php'); ?>
