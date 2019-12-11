<?php
    $MedicamentosSQL = $conexao->query("SELECT ID, Nome FROM medicamentos");
?>
<script>
// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTableMedicamentos').DataTable();
});
</script>
<div class="modal fade bs-example-modalMedicamento-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Consultar Medicamentos</h4>
        </div>
        <div class="modal-body">
              <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered" id="dataTableMedicamentos" width="100%" cellspacing="0">
                      <thead>
                          <tr>
                              <th>#</th>
                              <th>Nome</th>
                              <th></th>
                          </tr>
                      </thead>
                      <tfoot>
                          <tr>
                              <th>#</th>
                              <th>Nome</th>
                              <th></th>
                          </tr>
                      </tfoot>
                      <tbody>
                          <?php while($Medicamentos = mysqli_fetch_array($MedicamentosSQL)){ ?>
                          <tr>
                              <th><?php echo $Medicamentos['ID']; ?></th>
                              <td><?php echo $Medicamentos['Nome']; ?></td>
                              <td><button class="btn btn-default" data-dismiss="modal" type="button" onclick="retornarmedicamento(<?php echo $Medicamentos['ID']; ?>)">Selecionar</button></td>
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
      function retornarmedicamento(id){
        $.ajax({
          url: 'selects/retorna_medicamentos.php',
          method: 'POST',
          data: { 'ID' : id},
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDMedicamento').val(data.ID);
            $('#NomeMedicamento').val(data.Nome);
          }
        })
      }
  </script>
    
    
