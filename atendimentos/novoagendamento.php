<?php require('./cabecalho.php'); ?>
<body>
    <div class="container-fluid">
        <form action="#" method="POST">
            <div class="row">
                <h4>Cliente:</h4>
                <div class="col-lg-2">
                    <label for="">Código:</label>
                    <input type="text" class="form-control" name="IDCliente" readonly>
                </div>
                <div class="col-lg-8">
                    <label for="">Nome:</label>
                    <input type="text" class="form-control" name="NomeCliente">
                </div>
                <div class="col-lg-2">
                    <label for="">CPF:</label>
                    <input type="text" class="form-control" name="CPFCliente">
                </div>
            </div>
            <hr>
            <div class="row">
                <h4>Animal:</h4>
                <div class="col-lg-2">
                    <label for="">Código:</label>
                    <input type="text" class="form-control" name="IDAnimal" readonly>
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
                    <input type="text" class="form-control" name="IDMedico" readonly>
                </div>
                <div class="col-lg-6">
                    <label for="">Médico:</label>
                    <input type="text" class="form-control" name="NomeMedico">
                </div>
                <div class="col-lg-2">
                    <label for="">Data Agendamento:</label>
                    <input type="date" class="form-control" name="DataAgendamento">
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
                </div>
            </div>
        </form>
    </div>
</body>
</html>