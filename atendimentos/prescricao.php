<?php 
      require('../classes/conexao.php');
      $IDAtendimento = $_GET['Atendimento'];
?>
<link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
<div class="container-fluid">
<h3>Prescrição</h3>
<div class="alert alert-success hidden" role="alert" id="alertSucesso">
  Inserido com sucesso
</div>
<div class="alert alert-danger hidden" role="alert" id="alertErro">
  Erro ao inserir registro
</div>
<div class="form-group">
  <div class="row">
    <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalITPrescricao-lg">Pesquisar <i class="glyphicon glyphicon-search"></i></button>
  </div>
</div>
<?php require('modals/modalprescricao.php'); ?>
</div>
<form action="funcoes/fnc_insere_prescricao.php" method="POST" id="formPrescricao">
  <!--<div class="form-group">
    <label for="">Prescrição:</label>
    <textarea name="Prescricao" class="form-control" cols="30" rows="10"></textarea>
  </div>-->
  <div class="form-group">
    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
      <div class="panel panel-default">
        <div class="panel-heading" role="tab" id="heading1">
          <h4 class="panel-title">
            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse1" aria-expanded="false" aria-controls="collapse1">
              Itens Prescritos
            </a>
          </h4>
        </div>
        <div id="collapse1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading1">
          <div class="panel-body">
            <div class="form-group">
              <div class="row">
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" id="IDareaPrescricao">
                  <label for="">Código:</label>
                  <!--<input type="text" name="IDItemPrescrito[]" id="IDItemPrescrito" class="form-control">-->
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" id="NomeareaPrescricao">
                  <label for="">Nome:</label>
                  <!--<input type="text" name="NomeItemPrescrito[]" id="NomeItemPrescrito" class="form-control">-->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="invisible" style="position:absolute;">
      <input type="text" class="form-control" name="IDAtendimento" value="<?php echo $IDAtendimento; ?>">
  </div>
  <button class="btn btn-primary">Salvar</button>
</form>

<script src="../vendor/datatables/jquery.dataTables.js"></script>
<script src="../vendor/datatables/dataTables.bootstrap4.js"></script>
<script src="../js/demo/datatables-demo.js"></script>
<script language="text/javascript">
$(document).ready(function(){
  $('#formPrescricao').ajaxForm({
    success: function(data){
      if(data == '1'){  
        $("#alertSucesso").fadeTo(1, 1).removeClass('hidden');
        window.setTimeout(function() {
          $("#alertSucesso").fadeTo(500, 0).slideUp(500, function(){
          $("#alertSucesso").addClass('hidden');
    });
  }, 1000); 
      }else{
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