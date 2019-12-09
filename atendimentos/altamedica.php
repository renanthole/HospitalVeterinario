<?php 
    $IDAtendimento = $_GET['Atendimento'];
    require('../classes/conexao.php');
?>
<script>
    function Retorno(){
        if(document.getElementById('cb_retorno').checked){
            window.onload = $('#ip_retorno').show();
        }else{
            window.onload = $('#ip_retorno').hide();
        }
    }
</script>
<div class="container-fluid">
    <h3>Alta Médica</h3>
<div class="alert alert-success hidden" role="alert" id="alertSucesso">
  Inserido com sucesso
</div>
<div class="alert alert-danger hidden" role="alert" id="alertErro">
  Não foi possível realizar a alta do paciente.
</div>
<form action="funcoes/fnc_insere_alta.php" id="form" method="POST">
    <div class="row">
        <div class="col-md-2">
            <label for="">Código Motivo:</label>
            <input type="text" name="IDMotivoAltas" id="IDMotivoAltas" class="form-control">
        </div>
        <div class="col-md-8">
            <label for="">Motivo da Alta:</label>
            <div class="input-group">
                <input type="text" name="NomeMotivoAltas" class="form-control" id="NomeMotivoAltas" readonly>
                <span class="input-group-btn">
                  <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalMotivosAltas-lg"><i class="glyphicon glyphicon-search"></i></button>
                </span>
              </div>
        </div>
        <?php require('modals/modalmotivosaltas.php'); ?>
    </div>
    <br />
    <div class="row">
        <div class="col-md-2">
            <label for="">Agendar Retorno?</label>
            <input type="checkbox" name="" id="cb_retorno" class="form-control" onclick="Retorno()" checked>
        </div>
        <div class="col-md-2">
            <div id="ip_retorno">
                <label for="">Data do Retorno:</label>
                <input type="date" name="DataRetorno" class="form-control">
            </div>
        </div>
    </div>
    <div class="invisible">
        <input type="text" class="form-control" name="IDAtendimento" value="<?php echo $IDAtendimento; ?>">
    </div>
    <button class="btn btn-primary">Salvar</button>
</form>
</div>
<script>
$(document).ready(function(){
    $('#form').ajaxForm({
    success: function(data){
      if(data == '1'){  
        $('html, body').animate({scrollTop:0}, 'fast');
        $("#alertSucesso").fadeTo(1, 1).removeClass('hidden');
        window.setTimeout(function() {
          $("#alertSucesso").fadeTo(500, 0).slideUp(500, function(){
          $("#alertSucesso").addClass('hidden');
    });
  }, 1000); 
      }else{
        $('html, body').animate({scrollTop:0}, 'fast');
        $("#alertErro").fadeTo(1, 1).removeClass('hidden');
        window.setTimeout(function() {
          $("#alertErro").fadeTo(500, 0).slideUp(500, function(){
          $("#alertErro").addClass('hidden');
    });
  }, 1000); 
      }
    }
  })
})
</script>
  <script>
    var IDMotivoAlta = $('#IDMotivoAltas');
      IDMotivoAlta.blur(function(){
        $.ajax({
          url: 'selects/retorna_motivosaltas.php',
          method: 'POST',
          data: { 'ID' : IDMotivoAlta.val() },
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDMotivoAltas').val(data.ID);
            $('#NomeMotivoAltas').val(data.Nome);
          }
        })
      })
  </script>