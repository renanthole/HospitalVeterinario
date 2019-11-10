<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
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
  
<?php

  if(!isset($_POST['IDAnimal'])){
  }else{
    $IDAnimal = $_POST['IDAnimal'];
    $TipoAtendimento = $_POST['TipoAtendimento'];
    $IDMedico = $_POST['IDMedico'];
    $Leito = $_POST['IDLeito'];
    $VerificaAtendimentoSQL = $conexao->query("SELECT * FROM atendimentos WHERE IDAnimal = '$IDAnimal' AND Ativo = 1");
    if(mysqli_num_rows($VerificaAtendimentoSQL)>=1){
      $VerificaAtendimento = mysqli_fetch_assoc($VerificaAtendimentoSQL);
      $IDAtendimentoAberto = $VerificaAtendimento['ID'];
      echo '
          <div class="alert alert-danger" role="alert">
              Este animal já está passando por atendimento! Código do atendimento: '.$IDAtendimentoAberto.'
          </div>';
    }else{
      $conexao->query(
          "INSERT INTO atendimentos
           (IDAnimal, IDTipoAtendimento, IDMedico, IDLeitos, DataInicio, Ativo) 
           VALUES
           ('$IDAnimal', '$TipoAtendimento', '$IDMedico', '$Leito', NOW(), 1)
          ");
      $conexao->query(
          "UPDATE leitos SET Disponivel = 0
           WHERE ID = '$Leito'
          "
          );
        
      $Atendimento = mysqli_fetch_assoc($conexao->query("SELECT * FROM atendimentos WHERE IDAnimal = '$IDAnimal' AND IDMedico = '$IDMedico' AND Ativo = 1"));
      $IDAtendimentos = $Atendimento['ID'];
        
          echo '
          <br />
          <div class="alert alert-success" role="alert">
              Atendimento Registrado! <a href="./relatorios/termoresp_report.php?Documento='.$IDAtendimentos.'" target="_blank" class="alert-link">Deseja imprimir o Termo de Responsabilidade?</a>
          </div>';
    }
  }
?>
      <div class="container-fluid">
        <h1 class="mt-4">Novo Atendimento</h1>
        <hr>
        <form action="#" method="POST">
        <h4>Cliente</h4>
        <div class="row">
            <div class="col-lg-2">
              <label for="">ID:</label>
              <input type="text" id="IDCliente" name="IDCliente" class="form-control" readonly required>
            </div>
            <div class="col-lg-6">
              <label for="">Nome:</label>
              <div class="input-group">
                <input type="text" name="NomeCliente" id="NomeCliente" class="form-control">
                <span class="input-group-btn">
                  <button class="btn btn-default" type="button" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="glyphicon glyphicon-search"></i></button>
                </span>
              </div>
            </div>
            <div class="col-lg-4">
              <label for="">CPF:</label>
              <input type="text" name="CPFCliente" class="form-control" id="CPFCliente">
            </div>
        </div>
        <?php require('modals/modalconsultacliente.php'); ?>
        <?php require('modals/modalanimais.php'); ?>
            <h4>Animal</h4>
            <div class="row">
              <div class="col-md-2 mb-4">
                <label for="">ID:</label>
                <input type="text" class="form-control" id="IDAnimal" name="IDAnimal" placeholder="" >
              </div>
              <div class="col-md-6 mb-4">
                  <label for="">Nome:</label>
                  <div class="input-group">
                  <input type="text" class="form-control" id="NomeAnimal" name="NomeAnimal" placeholder="">
                    <span class="input-group-btn">
                      <button class="btn btn-default" type="button" data-toggle="modal" data-target=".bs-example-modalAnimal-lg"><i class="glyphicon glyphicon-search"></i></button>
                    </span>
                  </div>
                  
              </div> 
              <div class="col-md-2 mb-4">
                  <label for="">Espécie:</label>
                  <input type="text" class="form-control" id="EspecieAnimal" name="EspecieAnimal" placeholder="" readonly>
              </div> 
              <div class="col-md-2 mb-4">
                  <label for="">Raça:</label>
                  <input type="text" class="form-control" id="RacaAnimal" name="RacaAnimal" placeholder="" readonly>
              </div> 
            </div>
        <hr>

        <div class="row">
          <div class="col-md-3 mb-4">
            <label for="">Atendimento:</label>
            <select name="TipoAtendimento" class="form-control">
            <?php

              $AtendimentosSQL = $conexao->query("SELECT * FROM tipoatendimento ORDER BY Nome");

              while($Atendimento = mysqli_fetch_array($AtendimentosSQL)){
                echo '<option value="'.$Atendimento['ID'].'">'.$Atendimento['Nome'].'</option>';
              }
            
            ?>
            </select>
          </div>


        </div>
        <div class="row">
          <div class="col-lg-2">
              <label for="">Código:</label>
              <input type="text" name="IDMedico" id="IDMedico" class="form-control" readonly>
          </div>
          <div class="col-md-2 mb-4">
            <label for="">CRMV:</label>
            <input type="text" name="CRMVMedico" id="CRMVMedico" class="form-control" readonly>
          </div>
          <div class="col-md-8 mb-4">
            <label for="">Médico Veterinário:</label>
              <div class="input-group">
                <input type="text" id="NomeMedico" name="NomeMedico" class="form-control">
                <span class="input-group-btn">
                  <button class="btn btn-default" type="button" data-toggle="modal" data-target=".bs-example-modalMedico-lg"><i class="glyphicon glyphicon-search"></i></button>
                </span>
              </div>
          </div>
          <?php require('modals/modalmedico.php'); ?>
          <div class="col-lg-2">
              <label for="">Código:</label>
              <input type="text" name="IDLeito" id="IDLeito" class="form-control" readonly>
          </div>
          <div class="col-md-4 mb-4">
            <label for="">Leito:</label>
              <div class="input-group">
                <input type="text" id="NomeLeito" name="NomeLeito" class="form-control">
                <span class="input-group-btn">
                  <button class="btn btn-default" type="button" data-toggle="modal" data-target=".bs-example-modalLeito-lg"><i class="glyphicon glyphicon-search"></i></button>
                </span>
              </div>
          </div>
          <?php require('modals/modalleito.php'); ?>
        </div>
          <br />
        <button class="btn btn-primary">Salvar <i class="glyphicon glyphicon-floppy-disk"></i></button>
        <a href="./" class="btn btn-default">Cancelar</a>
        </form>
      </div>
      
<?php require('./rodape.php'); ?>


<script src="../vendor/datatables/jquery.dataTables.js"></script>
  <script src="../vendor/datatables/dataTables.bootstrap4.js"></script>
  <script src="../js/demo/datatables-demo.js"></script>
  