<?php require('./cabecalho.php'); ?>
<?php
    if(isset($_POST['CPF'])){
        $Usuario = $_GET['login'];
        $Usuario = mysqli_fetch_object($conexao->query("SELECT * FROM usuarios WHERE Usuario = '$Usuario'"));
        $IDUsuario = $Usuario['ID'];
        $Usuario = $_POST['Usuario'];
        $Nome = $_POST['Nome'];
        $Permissao = $_POST['Permissao'];
        $DataNascimento = $_POST['DataNascimento'];
        $Descricao = $_POST['Descricao'];
        $CPF = $_POST['CPF'];
        $IDFuncionario = $_POST['IDFuncionario'];
        $Email = $_POST['Email'];
        $Senha = lg5($_POST['Usuario']);
        $VerificaUsuario = $conexao->query("SELECT * FROM usuarios WHERE usuario = '$Usuario' OR cpf = '$CPF'");
        if(mysqli_num_rows($VerificaUsuario) >= 1){
            echo '
            <div class="container">
                <div class="alert alert-danger" role="alert">
                    Usuário já cadastrado!
                </div>
            </div>
            ';
        }else{
            $conexao->query(
                "INSERT INTO usuarios 
                 (IDUsuario, IDFuncionario, IDPermissao, Usuario, Nome, DataNascimento, Descricao, CPF, Email, DataCadastro, Senha, AlterarSenha, Ativo)
                 VALUES
                 ('$IDUsuario', '$IDFuncionario', '$Permissao', '$Usuario', '$Nome', '$DataNascimento', '$Descricao', '$CPF', '$Email', NOW(), '$Senha', 1, 1)");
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

<body>
<div class="container-fluid">
    <h1 class="mt-4">Cadastro Usuário</h1>
    <hr>
    <div id="msgAjax" class="text-danger"></div>
    <form action="#" method="POST">
        <div class="row">
            <div class="col-lg-2 mb-4">
                <label for="">Usuário:</label>
                <input type="text" name="Usuario" class="form-control" id="Usuario" placeholder="Usuário" required>
            </div>
            <div class="col-lg-8 mb-4">
                <label for="">Nome:</label>
                <input type="text" name="Nome" class="form-control" placeholder="Nome" required>
            </div>
            <div class="col-lg-2 mb-4">
                <label for="">Permissão:</label>
                <select name="Permissao" id="" class="form-control">
                    <?php
                        $PermissaoSLQ = $conexao->query("SELECT * FROM permissoes");
                        while($Permissao = mysqli_fetch_array($PermissaoSLQ)){
                            echo '<option value="'.$Permissao['ID'].'">'.$Permissao['Nome'].'</option>';
                        }      
                    ?>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-2 mb-4">
                <label for="">Data Nascimento:</label>
                <input type="date" name="DataNascimento" class="form-control">
            </div>
            <div class="col-lg-6 mb-4">
                <label for="">Descrição:</label>
                <input type="text" name="Descricao" class="form-control" placeholder="Descrição">
            </div>
            <div class="col-lg-4 mb-4">
                <label for="">CPF:</label>
                <input type="text" name="CPF" class="form-control" id="cpf" placeholder="CPF">
            </div>
        </div>
        <div class="row">
            <div class="col-lg-2 mb-4">
                <label for="">Funcionário:</label>
                <input type="text" id="disabledInput" name="IDFuncionario" class="form-control" placeholder="ID" readonly>
            </div>
            <div class="col-lg-6 mb-4">
                <label for="">Nome do Funcionário:</label>
                <input type="text" name="NomeFuncionario" class="form-control" id="inputFuncionario" placeholder="Funcionário">
            </div>
            <div class="col-lg-4 mb-4">
                <label for="">Email:</label>
                <input type="text" name="Email" class="form-control" placeholder="Email">
            </div>
        </div>
        <br />
        <button class="btn btn-primary">Cadastrar <i class="glyphicon glyphicon-floppy-disk"></i></button>
        <a href="./" class="btn btn-secondary">Voltar</a>
    </form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script language="javascript">
    var Usuario = $('#Usuario');
        Usuario.blur(function(){
            $.ajax({
                url: 'verificaUsuario.php', 
                type: 'POST', 
                data:{"Usuario" : Usuario.val()}, 
                success: function(data) { 
                console.log(data); 
                data = $.parseJSON(data); 
                $("#msgAjax").text(data.Usuario);
                }
            })
        });
</script>
</div>   
</body>
</html>