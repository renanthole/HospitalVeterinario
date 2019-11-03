<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
<?php
    if(isset($_POST['CPF'])){
        $Usuario = $_POST['Usuario'];
        $Nome = $_POST['Nome'];
        $Permissao = $_POST['Permissao'];
        $DataNascimento = $_POST['DataNascimento'];
        $Descricao = $_POST['Descricao'];
        $CPF = $_POST['CPF'];
        $IDFuncionario = $_POST['IDFuncionario'];
        $Email = $_POST['Email'];
        $Senha = md5($_POST['Usuario']);
        $Usuario = $_COOKIE['login'];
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
                 (IDFuncionario, IDPermissao, Usuario, Nome, DataNascimento, Descricao, CPF, Email, DataCadastro, Senha, AlterarSenha, UsuarioCadastro, Ativo)
                 VALUES
                 ('$IDFuncionario', '$Permissao', '$Usuario', '$Nome', '$DataNascimento', '$Descricao', '$CPF', '$Email', NOW(), '$Senha', 1, '$Usuario', 1)");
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
                <input type="text" name="CPF" class="form-control" id="CPFCliente" placeholder="CPF">
            </div>
        </div>
        <div class="row">
            <div class="col-lg-2 mb-4">
                <label for="">Funcionário:</label>
                <input type="text" id="IDFuncionario" name="IDFuncionario" class="form-control" placeholder="ID" readonly>
            </div>
            <div class="col-lg-6 mb-4">
                <label for="">Nome do Funcionário:</label>
                <div class="input-group">
                    <input type="text" name="NomeFuncionario" class="form-control" id="NomeFuncionario" placeholder="Funcionário">
                    <span class="input-group-btn">
                      <button class="btn btn-default" type="button" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="glyphicon glyphicon-search"></i></button>
                    </span>
                </div>
            </div>
            <?php require('modals/modalfuncionario.php'); ?>
            <div class="col-lg-4 mb-4">
                <label for="">Email:</label>
                <input type="text" name="Email" class="form-control" placeholder="Email">
            </div>
        </div>
        <br />
        <button class="btn btn-primary">Cadastrar <i class="glyphicon glyphicon-floppy-disk"></i></button>
        <a href="./" class="btn btn-default">Voltar</a>
    </form>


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
<?php require('./rodape.php'); ?>
<script src="../vendor/datatables/jquery.dataTables.js"></script>
<script src="../vendor/datatables/dataTables.bootstrap4.js"></script>
<script src="../js/demo/datatables-demo.js"></script>