<form action="#" method="POST">
<br />
    <div class="form-row">
        <div class="col-md-12 mb-4">
            <label for="">Receituário:</label>
            <textarea name="Receituario" class="form-control" cols="30" rows="10"></textarea>
        </div>
    </div>
    <button class="btn btn-primary">Salvar</button>

    <?php

    if(!isset($_POST['Receituario'])){

    }else{

        $Receituario = $_POST['Receituario'];
        $Usuario = $_COOKIE['login'];

        $conexao->query(
            "INSERT INTO Receituario 
            (IDAtendimentos, Texto, Ativo, Finalizado, UsuarioCadastro, DataDocumento)
            VALUES
            ('$IDAtendimento', '$Receituario', 1, 1, '$Usuario', NOW())
            ");

    echo '
    <div class="alert alert-success" role="alert">
        Salvooo!
    </div>
    <script>
    setTimeout(function(){
        window.location.href="./atendimento.php?Atendimento='.$IDAtendimento.'"
    }, 4000);
    </script>';
    }

    ?>

</form>