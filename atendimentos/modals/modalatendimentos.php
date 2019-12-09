<?php
require('selects/lista_atendimentos.php');
?>
<script>
// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTableAtendimentos').DataTable();
});
</script>
<div class="modal fade bs-example-modalAtendimentos-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Consultar Atendimentos</h4>
        </div>
        <div class="modal-body">
              <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered" id="dataTableAtendimentos" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Animal</th>
                                <th>Cliente</th>
                                <th>Data</th>
                                <th>Hora</th>
                                <th>Tipo Atendimento</th>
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
                                <th>Tipo Atendimento</th>
                                <th></th>
                            </tr>
                        </tfoot>
                        <tbody>
                        <?php while($Atendimento = mysqli_fetch_array($AtendimentoSQL)){ ?>
                        <?php $Data = date('d/m/Y', strtotime($Atendimento['DataInicio'])); ?>
                        <?php $Hora = date('H:i', strtotime($Atendimento['DataInicio'])); ?>
                            <tr>
                                <th><?php echo $Atendimento['ID']; ?></th>
                                <td><?php echo $Atendimento['Animal']; ?></td>
                                <td><?php echo $Atendimento['Cliente']; ?></td>
                                <td><?php echo $Data; ?></td>
                                <td><?php echo $Hora; ?></td>
                                <td><?php echo $Atendimento['TipoAtendimento']; ?></td>
                                <td><button class="btn btn-default" data-dismiss="modal" type="button" onclick="retornarAtendimento(<?php echo $Atendimento['ID']; ?>)">Selecionar</button></td>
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
      function retornarAtendimento(id){
        $.ajax({
          url: 'selects/retorna_atendimentos.php',
          method: 'POST',
          data: { 'ID' : id},
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDAtendimento').val(data.IDAtendimento);
            $('#IDAnimal').val(data.IDAnimal);
            $('#NomeAnimal').val(data.NomeAnimal);
            $('#EspecieAnimal').val(data.EspecieAnimal);
            $('#RacaAnimal').val(data.RacaAnimal);
            $('#IDCliente').val(data.IDCliente);
            $('#NomeCliente').val(data.NomeCliente);
            $('#CPFCliente').val(data.CPFCliente);
            $('#TipoAtendimento').val(data.TipoAtendimento);
            $('#IDMedico').val(data.IDMedico);
            $('#CRMV').val(data.CRMV);
            $('#NomeMedico').val(data.NomeMedico);
            $('#IDLeito').val(data.IDLeito);
            $('#NomeLeito').val(data.NomeLeito);
          }
        });
      }
  </script>
    
    
