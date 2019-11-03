<?php
    $FuncionariosSQL = $conexao->query("SELECT ID, Nome, Ativo FROM funcionarios");
?>
<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Consultar Funcionários</h4>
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
                              <th>Status</th>
                              <th></th>
                          </tr>
                      </thead>
                      <tfoot>
                          <tr>
                              <th>#</th>
                              <th>Nome</th>
                              <th>Status</th>
                              <th></th>
                          </tr>
                      </tfoot>
                      <tbody>
                          <?php while($Funcionarios = mysqli_fetch_array($FuncionariosSQL)){ ?>
                          <tr>
                              <th><?php echo $Funcionarios['ID']; ?></th>
                              <td><?php echo $Funcionarios['Nome']; ?></td>
                              <td><?php 
                                    if($Funcionarios['Ativo'] == 1){
                                        echo 'Ativo';
                                    }else{
                                        echo 'Inativo';
                                    }
                                ?></td>
                              <td><button class="btn btn-default" data-dismiss="modal" type="button" onclick="retornarFuncionario(<?php echo $Funcionarios['ID']; ?>)">Selecionar</button></td>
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
      function retornarFuncionario(id){
        $.ajax({
          url: 'selects/retorna_funcionario.php',
          method: 'POST',
          data: { 'ID' : id},
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDFuncionario').val(data.ID);
            $('#NomeFuncionario').val(data.Nome);
          }
        })
      }
  </script>
    
    
