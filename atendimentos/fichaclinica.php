<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<br />
<div class="container-fluid">
    <form action="./fichaclinica_funcao.php" method="POST">
        <div class="form-row">
            <label for="">Queixa Principal:</label>
            <textarea name="QueixaPrincipal" class="form-control" cols="30" rows="3"></textarea>
        </div>
        <br />
        <div class="form-row">
            <label for="">Queixa Atual:</label>
            <textarea name="QueixaAtual" class="form-control" cols="30" rows="2"></textarea>
        </div>
        <br />
        <div class="form-row">
            <label for="">Outros Sistemas:</label>
            <textarea name="OutrosSistemas" class="form-control" cols="30" rows="2"></textarea>
        </div>
        <br />
        <div class="form-row">
            <label for="">Manejo Geral:</label>
            <textarea name="ManejoGeral" class="form-control" cols="30" rows="2"></textarea>
        </div>
        <div class="form-row">
            <label for="">Saúde Progressa:</label>
            <textarea name="SaudeProgressa" class="form-control" cols="30" rows="1"></textarea>
        </div>
    </form>
</div>
</body>
</html>