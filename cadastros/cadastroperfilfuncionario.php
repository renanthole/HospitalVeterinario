<?php require('./cabecalho.php'); ?>
<?php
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
<body>
<div class="container-fluid">
    <h1 class="mt-4">Novo Perfil</h1>
    <form action="#" method="POST">
        <div class="row">
            <div class="col-md-6 mb-4">
                <label for="">Nome:</label>
                <input type="text" name="Nome" class="form-control" placeholder="" value="<?php echo isset($_GET['Altera']) == NULL ? "" : $_GET['Altera']?>">
            </div>
        </div>
        <br />
        <button class="btn btn-primary">Cadastro <i class="glyphicon glyphicon-floppy-disk"></i></button>
        <a href="./perfilfuncionario.php" class="btn btn-secondary">Cancelar</a>
        <div class="invisible">
            <label for="">ID:</label>
            <input type="text" name="ID" id="invisible" class="form-control" placeholder="" value="<?php echo isset($_GET['ID']) == NULL ? "" : $_GET['ID']?>">
        </div>
    </form>
</div>
</body>
</html>