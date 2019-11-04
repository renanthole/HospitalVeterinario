<?php
    $LeitosSQL = $conexao->query("SELECT ID, Nome, Disponivel FROM leitos WHERE disponivel = 1");
?>
<script>
// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTable1').DataTable();
});
</script>
<div class="modal fade bs-example-modalLeito-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Consultar Leitos</h4>
        </div>
        <div class="modal-body">
              <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered" id="dataTable1" width="100%" cellspacing="0">
                      <thead>
                          <tr>
                              <th>#</th>
                              <th>Nome</th>
                              <th>Disponibilidade</th>
                              <th></th>
                          </tr>
                      </thead>
                      <tfoot>
                          <tr>
                              <th>#</th>
                              <th>Nome</th>
                              <th>Disponibilidade</th>
                              <th></th>
                          </tr>
                      </tfoot>
                      <tbody>
                          <?php while($Leitos = mysqli_fetch_array($LeitosSQL)){ ?>
                          <tr>
                              <th><?php echo $Leitos['ID']; ?></th>
                              <td><?php echo $Leitos['Nome']; ?></td>
                              <td><?php 
                              if($Leitos['Disponivel'] == 1){
                                  echo 'Disponível';
                              }else{
                                  echo 'Indisponivel';
                              }?></td>
                              <td><button class="btn btn-default" data-dismiss="modal" type="button" onclick="retornarLeito(<?php echo $Leitos['ID']; ?>)">Selecionar</button></td>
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
      function retornarLeito(id){
        $.ajax({
          url: 'selects/retorna_leito.php',
          method: 'POST',
          data: { 'ID' : id},
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDLeito').val(data.ID);
            $('#NomeLeito').val(data.Nome);
          }
        })
        
      }
  </script>

    
    
