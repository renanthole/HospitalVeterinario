<?php
require('selects/lista_agendamentos.php');
?>
<script>
// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTableAgendamentos').DataTable();
});
</script>
<div class="modal fade bs-example-modalAgendamentos-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Consultar Agendamentos</h4>
        </div>
        <div class="modal-body">
              <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered" id="dataTableAgendamentos" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Animal</th>
                                <th>Cliente</th>
                                <th>Data</th>
                                <th>Hora</th>
                                <th>Motivo</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th>Animal</th>
                                <th>Cliente</th>
                                <th>Data</th>
                                <th>Hora</th>
                                <th>Motivo</th>
                                <th></th>
                            </tr>
                        </tfoot>
                        <tbody>
                        <?php while($Agendamentos = mysqli_fetch_array($AgendamentosSQL)){ ?>
                            <tr>
                                <th><?php echo $Agendamentos['ID']; ?></th>
                                <td><?php echo $Agendamentos['Animal']; ?></td>
                                <td><?php echo $Agendamentos['Cliente']; ?></td>
                                <td><?php echo $Agendamentos['DataAgendamento']; ?></td>
                                <td><?php echo $Agendamentos['HoraAgendamento']; ?></td>
                                <td><?php echo $Agendamentos['NomeMotivo']; ?></td>
                                <td><button class="btn btn-default" data-dismiss="modal" type="button" onclick="retornarAgendamento(<?php echo $Agendamentos['ID']; ?>)">Selecionar</button></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                  </table>
                </div>
            </div>
          </div>
        </div>
    </div>
  </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
  <script>
      function retornarAgendamento(id){
        $.ajax({
          url: 'selects/retorna_agendamentos.php',
          method: 'POST',
          data: { 'ID' : id},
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
      }
  </script>
    
    
