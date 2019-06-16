<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" media="screen" href="vendor/css/bootstrap.min.css" />
</head>
<body>

<div class="container">

    <div class="row">

        <div class="col-6">

            <form action="./login_funcao.php" method="POST">
        
            <div class="form-group">
                <label for="exampleInputEmail1">Usuário</label>
                <input type="text" class="form-control" name="Usuario" placeholder="Usuário" required>
                <small id="emailHelp" class="form-text text-muted"></small>
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Senha</label>
                <input type="password" class="form-control" name="Senha" placeholder="Senha" required>
            </div>
        
                <button class="btn btn-primary">Logar</button>
            </form>

        </div>

    </div>

</div>

</body>
</html>