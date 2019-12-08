  <?php
      require('./cabecalho.php');
      require('./menulateral.php');
  ?>
  <link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
  <?php
  date_default_timezone_set('America/Sao_Paulo');
    $DataHoje = date('d/m/Y', time());
    $DataHojeSQL = date('Y-m-d', time());
  ?>
<div class="container-fluid">
    <h1 class="mt-4">Agendamentos</h1>
    <a href="./novoagendamento.php">Novo agendamento</a><hr>
    <h4>Agenda de hoje - <?php echo $DataHoje; ?></h4><hr>
  <?php
  $AgendamentosSQL = $conexao->query(
      "SELECT ag.*, a.Nome AS Animal, c.Nome AS Cliente, c.Celular AS Celular FROM agendamentos ag
       INNER JOIN animais a ON a.ID = ag.IDAnimais
       INNER JOIN clientes c ON c.ID = a.IDClientes
       WHERE DataAgendamento = '$DataHojeSQL'
       AND ag.Ativo = 1");
  ?>
<script>
// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTableAgendamentos').DataTable();
});
</script>
<div class="table-responsive">
  <table class="table table-bordered" id="dataTableAgendamentos" width="100%" cellspacing="0">
      <thead>
          <tr>
              <th>#</th>
              <th>Animal</th>
              <th>Cliente</th>
              <th>Horario</th>
              <th></th>
          </tr>
      </thead>
      <tfoot>
          <tr>
              <th>#</th>
              <th>Animal</th>
              <th>Cliente</th>
              <th>Horario</th>
              <th></th>
          </tr>
      </tfoot>
      <tbody>
          <?php while($Agendamentos = mysqli_fetch_array($AgendamentosSQL)){ ?>
          <?php
            $Data = date('d/m/Y', strtotime($Agendamentos['DataAgendamento']));
            $Hora = date('H:i', strtotime($Agendamentos['HoraAgendamento']));
          ?>
          <tr>
              <th><?php echo $Agendamentos['ID']; ?></th>
              <td><?php echo $Agendamentos['Animal']; ?></td>
              <td><?php echo $Agendamentos['Cliente']; ?></td>
              <td><?php echo $Agendamentos['HoraAgendamento']; ?></td>
              <td><button type="button" class="btn btn-default" data-toggle="modal" data-target="#atenderconfirm<?php echo $Agendamentos['ID']; ?>">Atender</button>
              <a href="https://api.whatsapp.com/send?phone=+55<?php echo $Agendamentos['Celular']; ?>&text=Olá%20Senhor(a)%20<?php echo $Agendamentos['Cliente']; ?>%20estamos%20entrando%20em%20contato%20para%20confirmar%20seu%20agendamento%20no%20dia%20<?php echo $Data; ?>%20as%20<?php echo $Hora; ?>%20horas." 
              class="btn btn-primary" target="_blank"><i class="fa fa-whatsapp"></i> Confirmar</a>
              <a href="alteraragendamentos.php?Agendamento=<?php echo $Agendamentos['ID']; ?>" class="btn btn-warning">Alterar</a>
              <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#confirm<?php echo $Agendamentos['ID']; ?>">Excluir</button></td>
              <?php require('modals/confexcluiragendamento.php'); ?>
              <?php require('modals/confatenderagendamento.php'); ?>
          </tr>
          <?php } ?>
      </tbody>
  </table>
</div>
  </div>
<?php require('rodape.php'); ?>

<script src="../vendor/datatables/jquery.dataTables.js"></script>
<script src="../vendor/datatables/dataTables.bootstrap4.js"></script>
<script src="../js/demo/datatables-demo.js"></script>