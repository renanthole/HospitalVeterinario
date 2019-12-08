<?php
require('selects/lista_animal.php');
?>
<script>
// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTableAnimais').DataTable();
});
</script>
<div class="modal fade bs-example-modalAnimal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Consultar Animais</h4>
        </div>
        <div class="modal-body">
              <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered" id="dataTableAnimais" width="100%" cellspacing="0">
                      <thead>
                          <tr>
                              <th>#</th>
                              <th>Nome</th>
                              <th>Espécie</th>
                              <th>Cliente</th>
                              <th>CPF</th>
                              <th></th>
                          </tr>
                      </thead>
                      <tfoot>
                          <tr>
                              <th>#</th>
                              <th>Nome</th>
                              <th>Espécie</th>
                              <th>Cliente</th>
                              <th>CPF</th>
                              <th></th>
                          </tr>
                      </tfoot>
                      <tbody>
                      <?php while($Animal = mysqli_fetch_array($AnimalSQL)){ ?>
                        <tr>
                            <th><?php echo $Animal['IDAnimal']; ?></th>
                            <td><?php echo $Animal['Animal']; ?></td>
                            <td><?php echo $Animal['Especie']; ?></td>
                            <td><?php echo $Animal['NomeCliente']; ?></td>
                            <td><?php echo $Animal['CPF']; ?></td>
                            <td><button class="btn btn-default" data-dismiss="modal" type="button" onclick="retornarAnimal(<?php echo $Animal['IDAnimal']; ?>)">Selecionar</button></td>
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
      function retornarAnimal(id){
        $.ajax({
          url: 'selects/retorna_animal.php',
          method: 'POST',
          data: { 'ID' : id},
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
      }
  </script>
    
    
