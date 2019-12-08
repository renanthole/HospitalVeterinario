<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>

<?php
    if(isset($_POST['Perfil'])){
        $Perfil = $_POST['Perfil'];
        $CRMV = isset($_POST['CRMV']);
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
        if(mysqli_num_rows($Verifica)>=1){
            echo '
            <div class="container">
                <div class="alert alert-danger" role="alert">
                    Funcionário já cadastrado!
                </div>
            </div>
            ';
        }else{
            if($CRMV){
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
            }else{
                $conexao->query(
                    "INSERT INTO `funcionarios`
                    (`IDTipoFuncionarios`, `IDEmpresas`, `Nome`, `DataNascimento`, `Celular`, `Telefone`, `Email`, `CPF`, `RG`, `CEP`, `Rua`, `Bairro`, `Numero`, `Cidade`, `Estado`, `DataContratacao`, `Ativo`, `DataCadastro`, `UsuarioCadastro`) 
                    VALUES
                    ('$Perfil', 1, '$Nome', '$DataNascimento', '$Celular', '$Telefone', '$Email', '$CPF', '$RG', '$CEP', '$Rua', '$Bairro', '$Numero', '$Cidade', '$Estado', '$DataContratacao', 1, NOW(), '$Usuario')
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
    }
?>
<div class="container-fluid">
    <h3>Cadastro Funcionários</h3>
    <form action="#" method="POST">
        <div class="row">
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
        <div class="row">
            <div class="col-md-12 mb-4">
                <label for="">Nome:</label>
                <input type="text" name="Nome" class="form-control" placeholder="" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <label for="">CPF:</label>
                <input type="text" id="CPFCliente" name="CPF" class="form-control" placeholder="" required>
            </div>
            <div class="col-md-4 mb-4">
                <label for="">RG:</label>
                <input type="text" id="rg" name="RG" class="form-control" placeholder="">
            </div>
            <div class="col-md-4 mb-4">
                <label for="">Data de Nascimento:</label>
                <input type="date" name="DataNascimento" class="form-control" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2 mb-4">
                <label for="">CEP:</label>
                <input type="text" name="CEP" id="cep" class="form-control">
            </div>
            <div class="col-md-8 mb-4">
                <label for="">Rua:</label>
                <input type="text" name="Rua" id="rua" class="form-control">
            </div>
            <div class="col-md-2 mb-4">
                <label for="">Número:</label>
                <input type="text" name="Numero" class="form-control">
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 mb-4">
                <label for="">Bairro:</label>
                <input type="text" name="Bairro" id="bairro" class="form-control">
            </div>
            <div class="col-md-7 mb-4">
                <label for="">Cidade:</label>
                <input type="text" name="Cidade" id="cidade" class="form-control">
            </div>
            <div class="col-md-2 mb-4">
                <label for="">UF:</label>
                <input type="text" name="Estado" id="uf" class="form-control">
            </div>
        </div>
        <div class="row">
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
            <div class="col-md-6 mb-4">
                <label for="">Email:</label>
                <input type="email" id="" name="Email" class="form-control">
            </div>
        </div>
        <br />
        <button class="btn btn-primary">Cadastrar <i class="glyphicon glyphicon-floppy-disk"></i></button>
        <a href="./" class="btn btn-default">Voltar</a>
    </form>
</div>
<?php require('./rodape.php'); ?>

