<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
  
<?php

  if(!isset($_POST['IDAnimal'])){
  }else{
    $IDAnimal = $_POST['IDAnimal'];
    $TipoAtendimento = $_POST['TipoAtendimento'];
    $IDMedico = $_POST['IDMedico'];
    $Leito = $_POST['IDLeito'];
    $VerificaAtendimentoSQL = $conexao->query("SELECT * FROM atendimentos WHERE IDAnimal = '$IDAnimal' AND Ativo = 1");
    if(mysqli_num_rows($VerificaAtendimentoSQL)>0){
      $VerificaAtendimento = mysqli_fetch_assoc($VerificaAtendimentoSQL);
      $IDAtendimentoAberto = $VerificaAtendimento['ID'];
      echo '
          <br />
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
  <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>-->
      <div class="container-fluid">
        <h3>Novo Atendimento</h3>
        <hr>
        <form action="#" method="POST">
        <?php require('modals/modalanimais.php'); ?>
        <h4>Animal</h4>
        <div class="row">
          <div class="col-md-2 mb-4">
            <label for="">ID:</label>
            <input type="text" class="form-control" id="IDAnimal" name="IDAnimal" placeholder="" required>
          </div>
          <div class="col-md-6 mb-4">
              <label for="">Nome:</label>
              <div class="input-group">
              <input type="text" class="form-control" id="NomeAnimal" name="NomeAnimal" placeholder="" readonly>
                <span class="input-group-btn">
                  <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalAnimal-lg"><i class="glyphicon glyphicon-search"></i></button>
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
        <h4>Cliente</h4>
        <div class="row">
            <div class="col-lg-2">
              <label for="">ID:</label>
              <input type="text" id="IDCliente" name="IDCliente" class="form-control" required readonly>
            </div>
            <div class="col-lg-6">
              <label for="">Nome:</label>
              <input type="text" name="NomeCliente" id="NomeCliente" class="form-control" readonly>
            </div>
            <div class="col-lg-4">
              <label for="">CPF:</label>
              <input type="text" name="CPFCliente" class="form-control" id="CPFCliente" readonly>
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
              <input type="text" name="IDMedico" id="IDMedico" class="form-control" require>
          </div>
          <div class="col-md-2 mb-4">
            <label for="">CRMV:</label>
            <input type="text" name="CRMVMedico" id="CRMVMedico" class="form-control" readonly>
          </div>
          <div class="col-md-8 mb-4">
            <label for="">Médico Veterinário:</label>
              <div class="input-group">
                <input type="text" id="NomeMedico" name="NomeMedico" class="form-control" readonly>
                <span class="input-group-btn">
                  <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalMedico-lg"><i class="glyphicon glyphicon-search"></i></button>
                </span>
              </div>
          </div>
          <?php require('modals/modalmedico.php'); ?>
          <div class="col-lg-2">
              <label for="">Código:</label>
              <input type="text" name="IDLeito" id="IDLeito" class="form-control">
          </div>
          <div class="col-md-4 mb-4">
            <label for="">Leito:</label>
              <div class="input-group">
                <input type="text" id="NomeLeito" name="NomeLeito" class="form-control" readonly>
                <span class="input-group-btn">
                  <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalLeito-lg"><i class="glyphicon glyphicon-search"></i></button>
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

<script>
var IDMedico = $('#IDMedico');
  IDMedico.blur(function(){
    $.ajax({
      url: 'selects/retorna_medico.php',
      method: 'POST',
      data: { 'ID' : IDMedico.val() },
      success: function(data){
        console.log(data);
        data = $.parseJSON(data);
        $('#IDMedico').val(data.ID);
        $('#NomeMedico').val(data.Nome);
        $('#CRMVMedico').val(data.CRMV);
      }
    })
  })
</script>
<script>
var IDLeito = $('#IDLeito');
  IDLeito.blur(function(){
    $.ajax({
      url: 'selects/retorna_leito.php',
      method: 'POST',
      data: { 'ID' : IDLeito.val() },
      success: function(data){
        console.log(data);
        data = $.parseJSON(data);
        $('#IDLeito').val(data.ID);
        $('#NomeLeito').val(data.Nome);
      }
    })
  })
</script>
<script>
var IDAnimal = $('#IDAnimal');
  IDAnimal.blur(function(){
    $.ajax({
      url: 'selects/retorna_animal.php',
      method: 'POST',
      data: { 'ID' : IDAnimal.val() },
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
  })
</script>