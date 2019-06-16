<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Alterar Senha</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" media="screen" href="main.css" />
    <script src="main.js"></script>
</head>
<body>
<?php require('./cabecalho.php'); ?>

<div class="container">

    <form action="./alterarsenha_funcao.php" method="POST">
    
    <?php 
    
    
    $ID = $_GET['Usuario']; 
    echo '
    <div class="invisible">
    <input type="text" name="ID" class="form-control" value="'.$ID.'">
    </div>';
    ?>
    
        <div class="form-row">
            <div class="col-md-3 mb-3">
                <label for="">Nova senha:</label>
                <input type="password" name="Senha" class="form-control" placeholder="Senha" required>
            </div>
        </div>

        <div class="form-row">
            <div class="col-md-3 mb-3">
                <label for="">Confirmar nova senha:</label>
                <input type="password" name="ConfirmarSenha" class="form-control" placeholder="Confirme sua Senha" required>
            </div>
        </div>

        <button class="btn btn-primary">Salvar</button>

    </form>

</div>
    
</body>
</html>