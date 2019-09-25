<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="gridSystemModalLabel">Consultar Clientes</h4>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-2">
                            <label for="">Código:</label>
                            <input type="text" name="IDCliente" class="form-control">
                        </div>
                        <div class="col-lg-6">
                            <label for="">Nome:</label>
                            <input type="text" name="NomeCliente" class="form-control">
                        </div>
                        <div class="col-lg-4">
                            <label for="">CPF:</label>
                            <input type="text" name="CPFCliente" class="form-control">
                        </div>
                    </div>
                    <br />
                    <div class="row">
                        <?php
                            $ClientesSQL = $conexao->query(
                                "SELECT a.ID AS IDAnimal, a.Nome AS NomeAnimal, c.ID AS IDCliente,
                                        c.Nome AS NomeCliente, c.CPF AS CPFCliente,
                                        r.Nome AS NomeRaca, e.Nome AS NomeEspecie
                                 FROM animais a
                                 INNER JOIN clientes c ON c.ID = a.IDClientes
                                 INNER JOIN racas r ON r.ID = a.IDRacas
                                 INNER JOIN especies e ON e.ID = a.IDEspecies
                                 ");
                            while($Clientes = mysqli_fetch_assoc($ClientesSQL)){
                                echo '
                                <form action="novoagendamento.php" method="POST" id="pesquisacliente">
                                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                        <div class="panel panel-default">
                                            <div class="panel-heading" role="tab" id="headingOne">
                                              <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse'.$Clientes['IDCliente'].'" aria-expanded="false" aria-controls="collapse'.$Clientes['IDCliente'].'">
                                                  '.$Clientes['IDCliente'].' | '.$Clientes['NomeCliente'].' | '.$Clientes['CPFCliente'].'
                                                </a>
                                              </h4>
                                            </div>
                                            <div id="collapse'.$Clientes['IDCliente'].'" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                                              <div class="panel-body">
                                                  '.$Clientes['NomeAnimal'].' | '.$Clientes['NomeEspecie'].' | '.$Clientes['NomeRaca'].'
                                              </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>';
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script language="text/javascript">
    $('#pesquisacliente').ajaxForm({
        success: function(data){
            if(data == 0){
                alert('Erro!');
            }else{
                alert('Passou');
            }
        }
    })
</script>