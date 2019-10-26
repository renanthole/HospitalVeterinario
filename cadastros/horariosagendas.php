<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>

<?php

    if(isset($_POST['HorarioInicio'])){

        $SegundaFeira = $_POST['SegundaFeira'];
        $TercaFeira = $_POST['TercaFeira'];
        $QuartaFeira = $_POST['QuartaFeira'];
        $QuintaFeira = $_POST['QuintaFeira'];
        $SextaFeira = $_POST['SextaFeira'];
        $Sabado = $_POST['Sabado'];
        $Domingo = $_POST['Domingo'];
        $SegundaFeira = $_POST['SegundaFeira'];
        $HorarioInicio = $_POST['HorarioInicio'];
        $HorarioTermino = $_POST['HorarioTermino'];
        $TempoConsulta = $_POST['TempoConsulta'];

        $conexao->query(
            "INSERT INTO horariosagendas
            (SegundaFeira, TercaFeira, QuartaFeira, QuintaFeira, SextaFeira, Sabado, Domingo, HorarioInicio, HorarioTermino, TempoConsulta)
            VALUES
            ('$SegundaFeira', '$TercaFeira', '$QuartaFeira', '$QuintaFeira', '$SextaFeira', '$Sabado', '$Domingo', '$HorarioInicio', '$HorarioTermino', '$TempoConsulta')");
    }

?>
    <div class="container-fluid">
        <form action="#" method="POST">
            <div class="checkbox">
                <label for="">
                <input type="checkbox" name="SegundaFeira" value="1">
                    Segunda-Feira
                </label>
            </div>
            <div class="checkbox">
                <label for="">
                <input type="checkbox" name="TercaFeira" value="1">
                    Terça-Feira
                </label>
            </div>
            <div class="checkbox">
                <label for="">
                <input type="checkbox" name="QuartaFeira" value="1">
                    Quarta-Feira
                </label>
            </div>
            <div class="checkbox">
                <label for="">
                <input type="checkbox" name="QuintaFeira" value="1">
                    Quinta-Feira
                </label>
            </div>
            <div class="checkbox">
                <label for="">
                <input type="checkbox" name="SextaFeira" value="1">
                    Sexta-Feira
                </label>
            </div>
            <div class="checkbox">
                <label for="">
                <input type="checkbox" name="Sabado" value="1">
                    Sábado
                </label>
            </div>
            <div class="checkbox">
                <label for="">
                <input type="checkbox" name="Domingo" value="1">
                    Domingo
                </label>
            </div>
            <div class="col-lg-2">
                <label for="">Início:</label>
                <input type="time" name="HorarioInicio" class="form-control">
                <label for="">Termino:</label>
                <input type="time" name="HorarioTermino" class="form-control">
                <label for="">Tempo Consulta:</label>
                <input type="time" name="TempoConsulta" class="form-control">
            </div>
            <button class="btn btn-primary">Salvar <i class="glyphicon glyphicon-floppy-disk"></i></button>
            <a href="./" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
<?php require('./rodape.php'); ?>
