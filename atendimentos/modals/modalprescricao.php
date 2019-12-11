<?php
    $ITPrescricaoSQL = $conexao->query(
        "SELECT i.* FROM itensprescricao i
         WHERE Ativo = 1");
?>
<script>
// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTablePrescricao').DataTable();
});
</script>
<div class="modal fade bs-example-modalITPrescricao-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Itens para Prescrever</h4>
        </div>
        <div class="modal-body">
              <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered" id="dataTablePrescricao" width="100%" cellspacing="0">
                      <thead>
                          <tr>
                              <th>#</th>
                              <th>Descrição</th>
                              <th>Tipo</th>
                              <th></th>
                          </tr>
                      </thead>
                      <tfoot>
                          <tr>
                              <th>#</th>
                              <th>Descrição</th>
                              <th>Tipo</th>
                              <th></th>
                          </tr>
                      </tfoot>
                      <tbody>
                          <?php while($ITPrescricao = mysqli_fetch_array($ITPrescricaoSQL)){ ?>
                          <?php
                            if($ITPrescricao['IDMedicamentos'] != NULL || $ITPrescricao['IDMedicamentos'] > 0){
                                $Tipo = 'Medicamento';
                            }else{
                                $Tipo = 'Exame';
                            }
                          ?>
                          <tr>
                              <th><?php echo $ITPrescricao['ID']; ?></th>
                              <td><?php echo $ITPrescricao['Nome']; ?></td>
                              <td><?php echo $Tipo; ?></td>
                              <td><button class="btn btn-default" data-dismiss="modal" type="button" onclick="retornarItem(<?php echo $ITPrescricao['ID']; ?>)">Selecionar</button></td>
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
<script>
var IDareaPrescricao = $('#IDareaPrescricao');
var NomeareaPrescricao = $('#NomeareaPrescricao');
var i=0
function retornarItem(id){
    $.ajax({
        url: 'selects/retorna_itemprescrito.php',
        method: 'POST',
        data: { 'ID' : id},
        success: function(data){
          console.log(data);
          data = $.parseJSON(data);
              var lengthID = IDareaPrescricao.find("input:text").lengthID;
              IDareaPrescricao.append('<div style="margin-top:5px;"><input type="text" class="form-control" id="IDItemPrescrito'+i+'" name="IDItemPrescrito[]" /></div>');
              IDareaPrescricao.find("input:text").each(function() {
                $('#IDItemPrescrito'+i+'').val(data.ID)
              });
              var lengthNome = NomeareaPrescricao.find("input:text").lengthNome;
              NomeareaPrescricao.append('<div style="margin-top:5px;"><input type="text" class="form-control" id="NomeareaPrescricao'+i+'" name="NomeItemPrescrito[]" /></div>');
              NomeareaPrescricao.find("input:text").each(function() {
                $('#NomeareaPrescricao'+i+'').val(data.Nome)
              });
        }
    });  
    i++
}

</script>

    
    
