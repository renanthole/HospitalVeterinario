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



    <form action="#" method="POST">
        <div class="form-row">
            <div class="col-md-12">
                <label for="">Queixa Principal:</label>
                <textarea name="QueixaPrincipal" class="form-control" cols="30" rows="5"></textarea>
            </div>
        </div>
        <br />
        <div class="form-row">
            <div class="col-md-2">
                <label for="">TR:</label>
                <input type="number" step="any" class="form-control" name="TR">
            </div>
            <div class="col-md-2">
                <label for="">FC:</label>
                <input type="number" step="any" class="form-control" name="FC">
            </div>
            <div class="col-md-2">
                <label for="">FR:</label>
                <input type="number" step="any" class="form-control" name="FR">
            </div>
            <div class="col-md-2">
                <label for="">TPC:</label>
                <input type="number" step="any" class="form-control" name="TPC">
            </div>
            <div class="col-md-2">
                <label for="">MR:</label>
                <input type="number" step="any" class="form-control" name="MR">
            </div>
            <div class="col-md-2">
                <label for="">Hidratação:</label>
                <select name="Hidratacao" class="form-control">
                    <option value="+">+</option>
                    <option value="++">++</option>
                    <option value="+++">+++</option>
                </select>
            </div>
        </div>
        <br />
        <button class="btn btn-primary">Novo</button>
        <br />

    </form>

    <?php

    $Usuario = $_COOKIE['login'];

    if(!isset($_POST['QueixaPrincipal'])){

    }else{

        $QueixaPrincipal = $_POST['QueixaPrincipal'];
        $TR = $_POST['TR'];
        $FC = $_POST['FC'];
        $FR = $_POST['FR'];
        $TPC = $_POST['TPC'];
        $MR = $_POST['MR'];
        $Hidratacao = $_POST['Hidratacao'];

        $conexao->query(
        "INSERT INTO triagens 
        (IDAtendimentos, QueixaPrincipal, TR, FC, FR, TPC, MR, Hidratacao, Finalizado, DataDocumento, UsuarioCadastro) 
        VALUES 
        ('$IDAtendimento', '$QueixaPrincipal', '$TR', '$FC', '$FR', '$TPC', '$MR', '$Hidratacao', 1, NOW(), '$Usuario')"
        );

        echo '
        <div class="alert alert-success" role="alert">
            Salvo!
        </div>
        <script>
        setTimeout(function(){
            window.location.href="./atendimento.php?Atendimento='.$IDAtendimento.'"
        }, 4000);
        </script>';
    }


    ?>

</div>
    
</body>
</html>