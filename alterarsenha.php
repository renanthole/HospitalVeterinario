<?php require('./cabecalho.php'); ?>
<body>
<div class="container">
    <form action="./alterarsenha_funcao.php" method="POST">
    <?php 
    $ID = $_GET['Usuario']; 
    echo '
    <div class="invisible">
    <input type="text" name="ID" class="form-control" value="'.$ID.'">
    </div>';
    ?>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label for="">Nova senha:</label>
                <input type="password" name="Senha" class="form-control" placeholder="Senha" required>
            </div>
        </div>
        <div class="row">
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