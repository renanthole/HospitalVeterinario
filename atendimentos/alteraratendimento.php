<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
  
<?php

if(isset($_POST['IDAtendimento'])){
    $IDAtendimento = $_POST['IDAtendimento'];
    $IDAnimal = $_POST['IDAnimal'];
    $TipoAtendimento = $_POST['TipoAtendimento'];
    $IDMedico = $_POST['IDMedico'];
    $Leito = $_POST['IDLeito'];

    $AtendimentoAtual = mysqli_fetch_assoc($conexao->query("SELECT * FROM atendimentos WHERE ID = '$IDAtendimento'"));

    $conexao->query(
        "UPDATE atendimentos SET
         IDAnimal = '$IDAnimal', IDTipoAtendimento = '$TipoAtendimento', IDMedico = '$IDMedico', IDLeitos = '$Leito'
         WHERE ID = '$IDAtendimento'
        ");

    if($AtendimentoAtual['IDLeitos'] != $Leito){
        $LeitoAntigo = $AtendimentoAtual['IDLeitos'];
        $conexao->query(
            "UPDATE leitos SET Disponivel = 1
             WHERE ID = '$LeitoAntigo'"
        );
        $conexao->query(
            "UPDATE leitos SET Disponivel = 0
             WHERE ID = '$Leito'"
        );
    }
        
          echo '
          <br />
          <div class="alert alert-success" role="alert">
              Atendimento Alterado!
          </div>';
}
?>
      <div class="container-fluid">
        <h3>Alterar Atendimento</h3>
        <hr>
        <form action="#" method="POST">
        <?php require('modals/modalanimais.php'); ?>
        <?php require('modals/modalatendimentos.php'); ?>
        <div class="row">
            <div class="col-lg-2 col-sm-2 col-md-2 col-xs-12">
                <label for="">Atendimento:</label>                  
                <div class="input-group">
                    <input type="text" class="form-control" id="IDAtendimento" name="IDAtendimento" placeholder="" required>
                    <span class="input-group-btn">
                      <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalAtendimentos-lg"><i class="glyphicon glyphicon-search"></i></button>
                    </span>
                </div>
            </div>
        </div>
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
            <select name="TipoAtendimento" id="TipoAtendimento" class="form-control">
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
            <input type="text" name="CRMVMedico" id="CRMV" class="form-control" readonly>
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
        var Teste = $('#IDAtendimento');
        Teste.blur(function(){
            $.ajax({
              url: 'selects/retorna_atendimentos.php',
              method: 'POST',
              data: { 'ID' : Teste.val() },
              success: function(data){
                console.log(data);
                data = $.parseJSON(data);
                $('#IDAtendimento').val(data.IDAtendimento);
                $('#IDAnimal').val(data.IDAnimal);
                $('#NomeAnimal').val(data.NomeAnimal);
                $('#EspecieAnimal').val(data.EspecieAnimal);
                $('#RacaAnimal').val(data.RacaAnimal);
                $('#IDCliente').val(data.IDCliente);
                $('#NomeCliente').val(data.NomeCliente);
                $('#CPFCliente').val(data.CPFCliente);
                $('#TipoAtendimento').val(data.TipoAtendimento);
                $('#IDMedico').val(data.IDMedico);
                $('#CRMV').val(data.CRMV);
                $('#NomeMedico').val(data.NomeMedico);
                $('#IDLeito').val(data.IDLeito);
                $('#NomeLeito').val(data.NomeLeito);
              }
            });
        })
</script>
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
  