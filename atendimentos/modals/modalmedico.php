<?php
    $MedicosSQL = $conexao->query(
        "SELECT f.ID, f.Nome, f.CRMV, t.Nome AS NomePerfil 
         FROM funcionarios f 
         INNER JOIN tipofuncionarios t ON t.ID = f.IDTipoFuncionarios");
?>
<script>
// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTable2').DataTable();
});
</script>
<div class="modal fade bs-example-modalMedico-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Consultar Médicos</h4>
        </div>
        <div class="modal-body">
              <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered" id="dataTable2" width="100%" cellspacing="0">
                      <thead>
                          <tr>
                              <th>#</th>
                              <th>Nome</th>
                              <th>CRMV</th>
                              <th></th>
                          </tr>
                      </thead>
                      <tfoot>
                          <tr>
                              <th>#</th>
                              <th>Nome</th>
                              <th>CRMV</th>
                              <th></th>
                          </tr>
                      </tfoot>
                      <tbody>
                          <?php while($Medicos = mysqli_fetch_array($MedicosSQL)){ ?>
                          <tr>
                              <th><?php echo $Medicos['ID']; ?></th>
                              <td><?php echo $Medicos['Nome']; ?></td>
                              <td><?php echo $Medicos['CRMV']; ?></td>
                              <td><button class="btn btn-default" data-dismiss="modal" type="button" onclick="retornarMedico(<?php echo $Medicos['ID']; ?>)">Selecionar</button></td>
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
      function retornarMedico(id){
        $.ajax({
          url: 'selects/retorna_medico.php',
          method: 'POST',
          data: { 'ID' : id},
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDMedico').val(data.ID);
            $('#NomeMedico').val(data.Nome);
            $('#CRMVMedico').val(data.CRMV);
          }
        })
        
      }
  </script>

    
    
