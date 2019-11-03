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
        <div class="col-md-8">
            <label for="">Motivo da Alta:</label>
            <input type="text" name="NomeMotivoAltas" class="form-control" id="inputMotivoAlta">
        </div>
        <div class="col-md-2">
            <div class="invisible">
                <input type="text" name="IDMotivoAltas" class="form-control" readonly>
            </div>
        </div>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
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