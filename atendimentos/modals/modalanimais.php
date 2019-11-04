<?php
if(isset($_GET['IDClientes'])){
  $IDCliente = $_GET['IDClientes'];
  $ClientesSQL = $conexao->query("SELECT ID, Nome FROM animais WHERE IDClientes = '$IDCliente'");
}
?>
<div class="modal fade bs-example-modalAnimal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Consultar Animais</h4><?php echo $IDCliente; ?>
        </div>
        <div class="modal-body">
              <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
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
                          <?php while($Clientes = mysqli_fetch_array($ClientesSQL)){ ?>
                          <tr>
                              <th><?php echo $Clientes['ID']; ?></th>
                              <td><?php echo $Clientes['Nome']; ?></td>
                              <td><button class="btn btn-default" data-dismiss="modal" type="button" onclick="retornarCliente(<?php echo $Clientes['ID']; ?>)">Selecionar</button></td>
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
      function retornarCliente(id){
        $.ajax({
          url: 'selects/retorna_cliente.php',
          method: 'POST',
          data: { 'ID' : id},
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDCliente').val(data.ID);
            $('#NomeCliente').val(data.Nome);
            $('#CPFCliente').val(data.CPF);
          }
        })
      }
  </script>
    
    
