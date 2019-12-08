<?php
    $MotivosSQL = $conexao->query(
        "SELECT * FROM motivoagendamentos WHERE Ativo = 1");
?>
<script>
// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTable3').DataTable();
});
</script>
<div class="modal fade bs-example-modalMotivos-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Consultar Motivos</h4>
        </div>
        <div class="modal-body">
              <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered" id="dataTable3" width="100%" cellspacing="0">
                      <thead>
                          <tr>
                              <th>#</th>
                              <th>Descrição</th>
                              <th></th>
                          </tr>
                      </thead>
                      <tfoot>
                          <tr>
                              <th>#</th>
                              <th>Descrição</th>
                              <th></th>
                          </tr>
                      </tfoot>
                      <tbody>
                          <?php while($Motivos = mysqli_fetch_array($MotivosSQL)){ ?>
                          <tr>
                              <th><?php echo $Motivos['ID']; ?></th>
                              <td><?php echo $Motivos['Nome']; ?></td>
                              <td><button class="btn btn-default" data-dismiss="modal" type="button" onclick="retornarMotivo(<?php echo $Motivos['ID']; ?>)">Selecionar</button></td>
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
      function retornarMotivo(id){
        $.ajax({
          url: 'selects/retorna_motivos.php',
          method: 'POST',
          data: { 'ID' : id},
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDMotivo').val(data.ID);
            $('#NomeMotivo').val(data.Nome);
          }
        })
        
      }
  </script>

    
    
