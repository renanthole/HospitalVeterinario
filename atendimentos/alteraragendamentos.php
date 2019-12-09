<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
<?php
    if(isset($_GET['Agendamento'])){
        $Agendamento = $_GET['Agendamento'];
        $AgendamentoSQL = mysqli_fetch_assoc($conexao->query(
            "SELECT ag.*, a.Nome AS Animal, e.Nome AS Especie, r.Nome AS Raca,
             c.ID AS IDCliente, c.Nome AS Cliente, c.CPF AS CPFCliente, 
             f.Nome AS Medico, f.ID AS IDMedico, f.CRMV AS CRMV,
             m.ID AS IDMotivo, m.Nome AS NomeMotivo
             FROM agendamentos ag
             INNER JOIN animais a ON a.ID = ag.IDAnimais
             INNER JOIN clientes c ON c.ID = a.IDClientes
             INNER JOIN especies e ON e.ID = a.IDEspecies
             INNER JOIN racas r ON r.ID = a.IDRacas
             INNER JOIN funcionarios f ON f.ID = ag.IDMedicos
             INNER JOIN motivoagendamentos m ON m.ID = ag.IDMotivoAgendamento
             WHERE ag.ID = '$Agendamento'"));
    }
    if(isset($_POST['IDAnimal'])){
        $IDAgendamento = $_POST['IDAgendamento'];
        $IDCliente = $_POST['IDCliente'];
        $IDAnimal = $_POST['IDAnimal'];
        $IDMedico = $_POST['IDMedico'];
        $DataAgendamento = $_POST['DataAgendamento'];
        $HoraAgendamento = $_POST['HorarioAgendamento'];
        $IDMotivo = $_POST['IDMotivoAgendamento'];
        $Usuario = $_COOKIE['login'];

        $VerificaAgendamento = $conexao->query(
            "SELECT * FROM agendamentos 
             WHERE IDAnimais = '$IDAnimal'
             AND DataAgendamento BETWEEN NOW() AND '$DataAgendamento'
             AND HoraAgendamento = '$HoraAgendamento'
             AND Ativo = 1");

        if(mysqli_num_rows($VerificaAgendamento)>0){
            $Agendamento = mysqli_fetch_assoc($VerificaAgendamento);
            echo '
            <div class="container-fluid">
                <div class="alert alert-danger" role="alert">
                    Animal já tem um agendamento! Data Agendamento: '.$Agendamento['DataAgendamento'].' Hora: '.$Agendamento['HoraAgendamento'].'
                </div>
            </div>
            ';
        }
        else{
            $VerificaAgenda = $conexao->query(
                "SELECT * FROM agendamentos
                 WHERE IDMedicos = '$IDMedico'
                 AND DataAgendamento BETWEEN NOW() AND '$DataAgendamento'
                 AND HoraAgendamento = '$HoraAgendamento'
                 AND Ativo = 1
                 AND ID <> '$IDAgendamento'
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
                    "UPDATE agendamentos SET 
                    IDAnimais = '$IDAnimal', IDMedicos = '$IDMedico', IDMotivoAgendamento = '$IDMotivo',
                    DataAgendamento = '$DataAgendamento', HoraAgendamento = '$HoraAgendamento' WHERE ID = '$IDAgendamento'
                    ");

                echo '
                <div class="container-fluid">
                    <div class="alert alert-success" role="alert">
                        Agendamento alterado com sucesso!
                    </div>
                </div>
                ';
            }
        }
    }

?>

<body>
<div class="container-fluid">
    <h3>Alterar Agendamento</h3>
        <form action="#" method="POST">
            <?php require('modals/modalanimais.php'); ?>
            <?php require('modals/modalagendamentos.php'); ?>
            <div class="row">
                <div class="col-lg-2 col-sm-2 col-md-2 col-xs-12">
                    <label for="">Agendamento:</label>                  
                    <div class="input-group">
                        <input type="text" class="form-control" id="IDAgendamento" name="IDAgendamento" placeholder="" value="<?php echo (isset($_GET['Agendamento']) ? $Agendamento : ''); ?>">
                        <span class="input-group-btn">
                          <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalAgendamentos-lg"><i class="glyphicon glyphicon-search"></i></button>
                        </span>
                    </div>
                </div>
            </div>
            <h4>Animal</h4>
            <div class="row">
              <div class="col-md-2 mb-4">
                <label for="">ID:</label>
                <input type="text" class="form-control" id="IDAnimal" name="IDAnimal" placeholder="" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['ID'] : ''); ?>" required>
              </div>
              <div class="col-md-6 mb-4">
                  <label for="">Nome:</label>
                  <div class="input-group">
                  <input type="text" class="form-control" id="NomeAnimal" name="NomeAnimal" placeholder="" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['Animal'] : ''); ?>" readonly>
                    <span class="input-group-btn">
                      <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalAnimal-lg"><i class="glyphicon glyphicon-search"></i></button>
                    </span>
                  </div>
              </div>
              <div class="col-md-2 mb-4">
                  <label for="">Espécie:</label>
                  <input type="text" class="form-control" id="EspecieAnimal" name="EspecieAnimal" placeholder="" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['Especie'] : ''); ?>" readonly>
              </div> 
              <div class="col-md-2 mb-4">
                  <label for="">Raça:</label>
                  <input type="text" class="form-control" id="RacaAnimal" name="RacaAnimal" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['Raca'] : ''); ?>" placeholder="" readonly>
              </div> 
            </div>
            <h4>Cliente</h4>
            <div class="row">
                <div class="col-lg-2">
                  <label for="">ID:</label>
                  <input type="text" id="IDCliente" name="IDCliente" class="form-control" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['IDCliente'] : ''); ?>" required readonly>
                </div>
                <div class="col-lg-6">
                  <label for="">Nome:</label>
                  <input type="text" name="NomeCliente" id="NomeCliente" class="form-control" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['Cliente'] : ''); ?>" readonly>
                </div>
                <div class="col-lg-4">
                  <label for="">CPF:</label>
                  <input type="text" name="CPFCliente" class="form-control" id="CPFCliente" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['CPFCliente'] : ''); ?>" readonly>
                </div>
            </div>
            <hr>
            <div class="row">
                <h4>Agendamento:</h4>
                <div class="col-lg-2">
                    <label for="">Código:</label>
                    <input type="text" class="form-control" name="IDMedico" id="IDMedico" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['IDMedico'] : ''); ?>" required>
                </div>
                <div class="col-lg-2">
                    <label for="">CRMV:</label>
                    <input type="text" class="form-control" name="CRMVMedico" id="CRMV" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['CRMV'] : ''); ?>" readonly>
                </div>
                <div class="col-lg-8">
                    <label for="">Médico:</label>
                    <div class="input-group">
                    <input type="text" class="form-control" name="NomeMedico" id="NomeMedico" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['Medico'] : ''); ?>" readonly>
                      <span class="input-group-btn">
                        <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalMedico-lg"><i class="glyphicon glyphicon-search"></i></button>
                      </span>
                    </div>
                </div>
            </div>
            <?php require('modals/modalmedico.php'); ?>
            <?php require('modals/modalmotivos.php'); ?>
            <div class="row">
                <div class="col-lg-2">
                    <label for="">Data Agendamento:</label>
                    <input type="date" class="form-control" name="DataAgendamento" id="DataAgendamento" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['DataAgendamento'] : ''); ?>" required>
                </div>
                <div class="col-lg-2">
                    <label for="">Horário:</label>
                    <input type="time" class="form-control" name="HorarioAgendamento" id="HoraAgendamento" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['HoraAgendamento'] : ''); ?>" required>
                </div>
                <div class="col-lg-2">
                    <label for="">Código:</label>
                    <input type="text" class="form-control" name="IDMotivoAgendamento" id="IDMotivo" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['IDMotivo'] : ''); ?>">
                </div>
                <div class="col-lg-6">
                    <label for="">Motivo:</label>
                    <div class="input-group">
                    <input type="text" class="form-control" name="MotivoAgendamento" id="NomeMotivo" value="<?php echo (isset($_GET['Agendamento']) ? $AgendamentoSQL['NomeMotivo'] : ''); ?>" readonly>
                      <span class="input-group-btn">
                        <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalMotivos-lg"><i class="glyphicon glyphicon-search"></i></button>
                      </span>
                    </div>
                </div>
            </div><br />
            <button class="btn btn-primary">Salvar <i class="glyphicon glyphicon-floppy-disk"></i></button>
            <a href="./agendamentos.php" class="btn btn-default">Cancelar</a>
        </form>
    </div>
    <?php require('rodape.php'); ?>
</body>
</html>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script language="text/javascript">
    var DataAgendaMedico = $('#DataAgendamento');
    DataAgendaMedico.blur(function(){
        $.ajax({
            url: 'selects/verificaagenda.php',
            type: 'POST',
            data:{'DataAgendaMedico' : DataAgendaMedico.val()},
            success: function(data){
                console.log(data);
                data = $.parseJSON(data);
                $('#msgAJAX').text(data.DataAgendaMedico;)
            }
        })
    });
</script>
<script language="text/javascript">
    var HoraAgendaMedico = $('#HoraAgendamento');
    HoraAgendaMedico.blur(function(){
        $.ajax({
            url: 'selects/verificaagenda.php',
            type: 'POST',
            data:{'HoraAgendaMedico' : HoraAgendaMedico.val()},
            success: function(data){
                console.log(data);
                data = $.parseJSON(data);
                $('#msgAJAX').text(data.HoraAgendaMedico;)
            }
        })
    });
</script>
<script src="../vendor/datatables/jquery.dataTables.js"></script>
<script src="../vendor/datatables/dataTables.bootstrap4.js"></script>
<script src="../js/demo/datatables-demo.js"></script>
<script>
    var IDAgendamento = $('#IDAgendamento');
    IDAgendamento.blur(function(){
        $.ajax({
          url: 'selects/retorna_agendamentos.php',
          method: 'POST',
          data: { 'ID' : IDAgendamento.val() },
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDAgendamento').val(data.IDAgendamento);
            $('#IDAnimal').val(data.IDAnimal);
            $('#NomeAnimal').val(data.NomeAnimal);
            $('#EspecieAnimal').val(data.EspecieAnimal);
            $('#RacaAnimal').val(data.RacaAnimal);
            $('#IDCliente').val(data.IDCliente);
            $('#NomeCliente').val(data.NomeCliente);
            $('#CPFCliente').val(data.CPFCliente);
            $('#IDMedico').val(data.IDMedico);
            $('#CRMV').val(data.CRMV);
            $('#NomeMedico').val(data.NomeMedico);
            $('#DataAgendamento').val(data.DataAgendamento);
            $('#HoraAgendamento').val(data.HoraAgendamento);
            $('#IDMotivo').val(data.IDMotivo);
            $('#NomeMotivo').val(data.NomeMotivo);
          }
        })
    })
</script>
<script>
var IDMedico = $('#IDMedico');
  IDMedico.blur(function(){
    $.ajax({
      url: 'selects/retorna_medico.php',
      method: 'POST',
      data: { 'ID' : IDMedico.val() },
      success: function(data){
        console.log(data);
        data = $.parseJSON(data);
        $('#IDMedico').val(data.ID);
        $('#NomeMedico').val(data.Nome);
        $('#CRMVMedico').val(data.CRMV);
      }
    })
  })
</script>
<script>
var IDAnimal = $('#IDAnimal');
  IDAnimal.blur(function(){
    $.ajax({
      url: 'selects/retorna_animal.php',
      method: 'POST',
      data: { 'ID' : IDAnimal.val() },
      success: function(data){
        console.log(data);
        data = $.parseJSON(data);
        $('#IDAnimal').val(data.IDAnimal);
        $('#NomeAnimal').val(data.NomeAnimal);
        $('#EspecieAnimal').val(data.EspecieAnimal);
        $('#RacaAnimal').val(data.RacaAnimal);
        $('#IDCliente').val(data.IDClientes);
        $('#NomeCliente').val(data.NomeCliente);
        $('#CPFCliente').val(data.CPFCliente);
      }
    })
  })
</script>
<script>
var IDMotivo = $('#IDMotivo');
    IDMotivo.blur(function(){
      $.ajax({
        url: 'selects/retorna_motivos.php',
        method: 'POST',
        data: { 'ID' : IDMotivo.val() },
        success: function(data){
          console.log(data);
          data = $.parseJSON(data);
          $('#IDMotivo').val(data.ID);
          $('#NomeMotivo').val(data.Nome);
        }
      })
    })
</script>