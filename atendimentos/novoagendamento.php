<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<?php

    if(isset($_POST['IDAnimal'])){
        $IDCliente = $_POST['IDCliente'];
        $IDAnimal = $_POST['IDAnimal'];
        $IDMedico = $_POST['IDMedico'];
        $DataAgendamento = $_POST['DataAgendamento'];
        $HoraAgendamento = $_POST['HorarioAgendamento'];
        $IDMotivo = $_POST['MotivoAgendamento'];
        $Usuario = $_COOKIE['login'];

        $VerificaAgendamento = $conexao->query(
            "SELECT * FROM agendamentos 
             WHERE IDAnimal = '$IDAnimal'
             AND DataAgendamento BETWEEN NOW() AND '$DataAgendamento'
             AND HorarioAgendamento = '$HoraAgendamento'
             AND Ativo = 1");

        if(mysqli_num_rows($VerificaAgendamento)>0){
            $Agendamento = mysqli_fetch_assoc($VerificaAgendamento);
            echo '
            <div class="container-fluid">
                <div class="alert alert-danger" role="alert">
                    Animal já tem um agendamento! Data Agendamento: '.$Agendamento['DataAgendamento'].' Hora: '.$Agendamento['HorarioAgendamento'].'
                </div>
            </div>
            ';
        }
        else{
            $VerificaAgenda = $conexao->query(
                "SELECT * FROM agendamentos
                 WHERE IDMedico = '$IDMedico'
                 AND DataAgendamento BETWEEN NOW() AND '$DataAgendamento'
                 AND HorarioAgendamento = '$HoraAgendamento'
                 AND Ativo = 1
                ");

            if(mysqli_num_rows($VerificaAgenda)>0){
                echo '
                <div class="container-fluid">
                    <div class="alert alert-danger" role="alert">
                        Médico com agenda ocupada na data e hora escolhidas!
                    </div>
                </div>
                ';
            }else{
                $conexao->query(
                    "INSERT INTO agendamentos 
                    (IDAnimal, IDMedico, IDMotivoAgendamento, DataAgendamento, HorarioAgendamento, UsuarioCadastro, DataCadastro, Ativo) 
                    VALUES 
                    ('$IDAnimal', '$IDMedico', '$IDMotivo', '$DataAgendamento', '$HoraAgendamento', '$Usuario', NOW(), 1)
                    ");

                echo '
                <div class="container-fluid">
                    <div class="alert alert-success" role="alert">
                        Agendamento realizado!
                    </div>
                </div>
                ';
            }
        }
    }

?>

<body>
    <div class="container-fluid">
        <form action="#" method="POST">
            <div class="row">
                <h4>Cliente:</h4>
                <div class="col-lg-2">
                    <label for="">Código:</label>
                    <input type="text" class="form-control" name="IDCliente">
                </div>
                <div class="col-lg-8">
                    <label for="">Nome:</label>
                    <div class="input-group">
                    <input type="text" class="form-control" name="NomeCliente">
                      <span class="input-group-btn">
                        <button class="btn btn-default" type="button" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="glyphicon glyphicon-search"></i></button>
                      </span>
                    </div>
                </div>
                <div class="col-lg-2">
                    <label for="">CPF:</label>
                    <input type="text" class="form-control" name="CPFCliente">
                </div>
            </div>
            <?php require('modals/modalconsultacliente.php'); ?>
            <hr>
            <div class="row">
                <h4>Animal:</h4>
                <div class="col-lg-2">
                    <label for="">Código:</label>
                    <input type="text" class="form-control" name="IDAnimal">
                </div>
                <div class="col-lg-6">
                    <label for="">Nome:</label>
                    <input type="text" class="form-control" name="NomeAnimal">
                </div>
                <div class="col-lg-2">
                    <label for="">Espécie:</label>
                    <input type="text" class="form-control" name="EspecieAnimal" readonly>
                </div>
                <div class="col-lg-2">
                    <label for="">Raça:</label>
                    <input type="text" class="form-control" name="RacaAnimal" readonly>
                </div>
            </div>
            <hr>
            <div class="row">
                <h4>Agendamento:</h4>
                <div class="col-lg-2">
                    <label for="">Código:</label>
                    <input type="text" class="form-control" name="IDMedico">
                </div>
                <div class="col-lg-6">
                    <label for="">Médico:</label>
                    <input type="text" class="form-control" name="NomeMedico">
                </div>
                <div class="col-lg-2">
                    <label for="">Data Agendamento:</label>
                    <input type="date" class="form-control" name="DataAgendamento" id="DataAgendamento">
                </div>
                <div class="col-lg-2">
                    <label for="">Horário:</label>
                    <input type="time" class="form-control" name="HorarioAgendamento">
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <label for="">Motivo:</label>
                    <input type="text" class="form-control" name="MotivoAgendamento">
                </div><a href=""></a>
            </div><br />
            <button class="btn btn-primary">Salvar <i class="glyphicon glyphicon-floppy-disk"></i></button>
        </form>
    </div>
</body>
</html>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script language="text/javascript">
    $(document).ready(function(){
        
    });
    var AgendaMedico = $('#DataAgendamento');
    AgendaMedico.blur(function(){
        $.ajax({
            url: 'verificaagenda.php',
            type: 'POST',
            data:{'AgendaMedico' : AgendaMedico.val()},
            success: function(data){
                console.log(data);
                data = $.parseJSON(data);
                $('#msgAJAX').text(data.AgendaMedico;)
            }
        })
    });
</script>