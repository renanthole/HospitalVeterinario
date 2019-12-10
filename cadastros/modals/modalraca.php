<?php
    $RacasSQL = $conexao->query("SELECT r.ID AS ID, r.Nome AS Nome, e.Nome AS NomeEspecie 
                                FROM racas r
                                INNER JOIN especies e ON e.ID = r.IDEspecies");
?>
<script>
// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTable2').DataTable();
});
</script>
<div class="modal fade bs-example-modalRaca-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Consultar Raças</h4>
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
                              <th>Espécie</th>
                              <th></th>
                          </tr>
                      </thead>
                      <tfoot>
                          <tr>
                              <th>#</th>
                              <th>Nome</th>
                              <th>Espécie</th>
                              <th></th>
                          </tr>
                      </tfoot>
                      <tbody>
                          <?php while($Racas = mysqli_fetch_array($RacasSQL)){ ?>
                          <tr>
                              <th><?php echo $Racas['ID']; ?></th>
                              <td><?php echo $Racas['Nome']; ?></td>
                              <td><?php echo $Racas['NomeEspecie']; ?></td>
                              <td><button class="btn btn-default" data-dismiss="modal" type="button" onclick="retornarRaca(<?php echo $Racas['ID']; ?>)">Selecionar</button></td>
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
      function retornarRaca(id){
        $.ajax({
          url: 'selects/retorna_raca.php',
          method: 'POST',
          data: { 'ID' : id},
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDRaca').val(data.ID);
            $('#NomeRaca').val(data.NomeRaca);
            $('#NomeEspecie').val(data.NomeEspecie);
          }
        })
      }
  </script>
    
    
