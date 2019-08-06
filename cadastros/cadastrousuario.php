<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Novo Usuário</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" media="screen" href="main.css" />

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript" src="../js/jquery-1.4.2.js"></script>
    <script type='text/javascript' src="../js/jquery.autocomplete.js"></script>
    <script type='text/javascript' src="../js/completefuncionario.js"></script>
    <script type='text/javascript' src="../js/autocompletes.js"></script>
    <link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />

    <script type="text/javascript">
    $("#telefone").mask("(00) 0000-0000");
    $("#celular").mask("(00) 00000-0000");
    $('#cpf').mask("000.000.000-00");
    
    </script>

</head>
<body>

<div class="d-flex" id="wrapper">

<?php
    require('./menulateral.php');
?>

<div id="page-content-wrapper">

    <?php
        require('./cabecalho.php');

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
        $Senha = md5($_POST['Usuario']);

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
    ?>

  <div class="container-fluid">
    <h1 class="mt-4">Cadastro Usuário</h1>
    <hr>
    <form action="#" method="POST">
        <div class="form-row">
            <div class="col-md-2 mb-4">
                <label for="">Usuário</label>
                <input type="text" name="Usuario" class="form-control" placeholder="Usuário">
            </div>
            <div class="col-md-8 mb-4">
                <label for="">Nome</label>
                <input type="text" name="Nome" class="form-control" placeholder="Nome">
            </div>
            <div class="col-md-2 mb-4">
                <label for="">Permissão</label>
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
        <div class="form-row">
            <div class="col-md-2 mb-4">
                <label for="">Data Nascimento</label>
                <input type="date" name="DataNascimento" class="form-control">
            </div>
            <div class="col-md-6 mb-4">
                <label for="">Descrição</label>
                <input type="text" name="Descricao" class="form-control" placeholder="Descrição">
            </div>
            <div class="col-md-4 mb-4">
                <label for="">CPF</label>
                <input type="text" name="CPF" class="form-control" id="cpf" placeholder="CPF">
            </div>
        </div>
        <div class="form-row">
            <div class="col-md-2 mb-4">
                <label for="">Funcionário</label>
                <input type="text" id="disabledInput" name="IDFuncionario" class="form-control" placeholder="ID" readonly>
            </div>
            <div class="col-md-6 mb-4">
                <label for="">Nome do Funcionário</label>
                <input type="text" name="NomeFuncionario" class="form-control" id="inputFuncionario" placeholder="Funcionário">
            </div>
            <div class="col-md-4 mb-4">
                <label for="">Email</label>
                <input type="text" name="Email" class="form-control" placeholder="Email">
            </div>
        </div>

        <button class="btn btn-primary">Cadastrar</button>
        <a href="./cadastros.php" class="btn btn-secondary">Voltar</a>
    </form>

</div>
<!-- /#page-content-wrapper -->

</div>
<!-- /#wrapper -->



<!--<script src="../vendor/jquery/jquery.min.js"></script>-->
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
$("#menu-toggle").click(function(e) {
  e.preventDefault();
  $("#wrapper").toggleClass("toggled");
});
</script>
    
</body>
</html>