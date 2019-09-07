<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
</head>
<body>

<div class="container-fluid">
        <form action="./login_funcao.php" method="POST">
            <div class="row">
                <div class="col-lg-4">
                    <label for="exampleInputEmail1">Usuário</label>
                    <input type="text" class="form-control" name="Usuario" placeholder="Usuário" required>
                    <small id="emailHelp" class="form-text text-muted"></small>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <label for="exampleInputPassword1">Senha</label>
                    <input type="password" class="form-control" name="Senha" placeholder="Senha" required>
                </div>
            </div><br />
        <button class="btn btn-primary">Logar</button>
        </form>
        
</div>
</body>
</html>