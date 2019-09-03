<?php

    $HistoricoAtendimentos = $conexao->query(
        "SELECT a.*, u.Nome AS NomeMedico, t.Nome AS TipoAtendimento,
         c.ID AS IDCliente, c.Nome AS NomeCliente, c.DataNascimento AS DataNascimentoCliente,
         c.Celular AS CelularCliente, c.Telefone AS TelefoneCliente, c.Email AS EmailCliente,
         c.CPF AS CPFCliente, c.RG AS RGCliente, c.CEP AS CEPCliente, c.Rua AS RuaCliente,
         c.Bairro AS BairroCliente, c.Numero AS NumeroCliente, c.Cidade AS CidadeCliente,
         c.Estado AS EstadoCliente
        FROM atendimentos a
        INNER JOIN usuarios u ON u.ID = a.IDMedico
        INNER JOIN tipoatendimento t ON t.ID = a.IDTipoAtendimento
        INNER JOIN animais n ON n.ID = a.IDAnimal
        INNER JOIN clientes c ON c.ID = n.IDClientes
        WHERE a.IDAnimal = '$IDAnimal'
        ORDER BY a.DataInicio DESC LIMIT 3
        ");

echo '
        <div id="myModal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel"></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
            <h4>Histórico de atendimentos:</h4>
                <table class="table table-sm">
                <thead>
                  <tr>
                    <th scope="col">Atendimento</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Data Atendimento</th>
                    <th scope="col">Data Alta</th>
                    <th scope="col">Médico</th>
                  </tr>
                </thead>
                <tbody>';
                while($Historico = mysqli_fetch_array($HistoricoAtendimentos)){
                
                echo '
                  <tr>
                    <th scope="row">'.$Historico['ID'].'</th>
                    <td>'.$Historico['TipoAtendimento'].'</td>
                    <td>'.date('d/m/Y', strtotime($Historico['DataInicio'])).'</td>';
                    if($Historico['DataAlta'] != NULL)
                    {
                    echo '<td>'.date('d/m/Y', strtotime($Historico['DataAlta'])).'</td>';
                    }else{
                    echo '<td></td>';
                    }
                    echo'
                    <td>'.$Historico['NomeMedico'].'</td>
                  </tr>';
                }
                echo '
                </tbody>
                </table> 
                <hr>
                <h4>Dados do Cliente:</h4>
                <hr>
                <div class="row">
                    <div class="col-md-2 mb-4">
                        <label for="">ID:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['IDCliente'].'" readonly>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="">Nome:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['NomeCliente'].'" readonly>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label for="">Data de Nascimento:</label>
                        <input type="text" class="form-control" value="'.$DataNascimentoCliente.'" readonly>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <label for="">Celular:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['CelularCliente'].'" readonly>
                    </div>
                    <div class="col-md-3 mb-4">
                        <label for="">Telefone:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['TelefoneCliente'].'" readonly>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="">Email:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['EmailCliente'].'" readonly>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="">CPF:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['CPFCliente'].'" readonly>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="">RG:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['RGCliente'].'" readonly>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-2 mb-4">
                        <label for="">CEP:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['CEPCliente'].'" readonly>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="">Rua:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['RuaCliente'].'" readonly>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label for="">Bairro:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['BairroCliente'].'" readonly>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="">Cidade:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['CidadeCliente'].'" readonly>
                    </div>
                    <div class="col-md-3 mb-4">
                        <label for="">Estado:</label>
                        <input type="text" class="form-control" value="'.$Atendimento['EstadoCliente'].'" readonly>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
            </div>
          </div>
        </div>
      </div>';
?>