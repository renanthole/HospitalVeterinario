<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<?php
    $HorariosAgendasSQL = $conexao->query("SELECT * FROM horariosagendas");

    if(isset($_POST['IDMedico'])){
        $IDMedico = $_POST['IDMedico'];
        $IDHorarioAgendamento = $_POST['IDHorariosAgendas'];
        $Usuario = $_COOKIE['login'];

        $conexao->query(
            "INSERT INTO agendas 
            (IDHorariosAgendas, IDMedico, UsuarioCadastro, DataCadastro, Ativo)
            VALUES 
            ('$IDHorarioAgendamento', '$IDMedico', '$Usuario', NOW(), 1)");
    }
?>
    <div class="container-fluid">
        <form action="#" method="POST">
            <div class="row">
                <div class="col-lg-2">
                    <label for="">Código:</label>
                    <input type="text" class="form-control" name="IDMedico">
                </div>
                <div class="col-lg-10">
                    <label for="">Médico:</label>
                    <input type="text" class="form-control" name="NomeMedico">
                </div>
            </div><br />
            <div class="container-fluid">
                <label for="">Agendas:</label>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Segunda-Feira</th>
                                        <th>Terça-Feira</th>
                                        <th>Quarta-Feira</th>
                                        <th>Quinta-Feira</th>
                                        <th>Sexta-Feira</th>
                                        <th>Sabado</th>
                                        <th>Domingo</th>
                                        <th>Horário Início</th>
                                        <th>Horário Termino</th>
                                        <th>Tempo Consulta</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                while($HorariosAgendas = mysqli_fetch_array($HorariosAgendasSQL)){
                                    echo '
                                    <tr>
                                        <th><input type="checkbox" name="IDHorariosAgendas" value="'.$HorariosAgendas['ID'].'"></th>
                                        <th>'.$HorariosAgendas['SegundaFeira'].'</th>
                                        <th>'.$HorariosAgendas['TercaFeira'].'</th>
                                        <th>'.$HorariosAgendas['QuartaFeira'].'</th>
                                        <th>'.$HorariosAgendas['QuintaFeira'].'</th>
                                        <th>'.$HorariosAgendas['SextaFeira'].'</th>
                                        <th>'.$HorariosAgendas['Sabado'].'</th>
                                        <th>'.$HorariosAgendas['Domingo'].'</th>
                                        <th>'.$HorariosAgendas['HorarioInicio'].'</th>
                                        <th>'.$HorariosAgendas['HorarioTermino'].'</th>
                                        <th>'.$HorariosAgendas['TempoConsulta'].'</th>
                                    </tr>';
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <button class="btn btn-primary">Salvar <i class="glyphicon glyphicon-floppy-disk"></i></button>
            <a href="./" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    <?php require('./rodape.php'); ?>