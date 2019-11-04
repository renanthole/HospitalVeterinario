
<?php
require('../classes/conexao.php');
$IDAtendimento = $_GET['Atendimento'];
$AnimalSQL = mysqli_fetch_assoc($conexao->query("SELECT id, nome FROM animais WHERE id = '$IDAtendimento'"));
?>
<div class="container-fluid">
    <h3>Autorização para Eutanásia</h3>
    <div class="alert alert-success hidden" role="alert" id="alertSucesso">
      Inserido com sucesso
    </div>
    <div class="alert alert-danger hidden" role="alert" id="alertErro">
      Já foi gerado uma autorização para este atendimento. <a href="">Deseja reimprimir?</a>
    </div>
    <form action="funcoes/fnc_insere_eutanasia.php" id="form" method="POST">
        <div class="row">
            <label>Deseja gerar o termo de Autorização para Eutanásia?</label>
        </div>
        <div class="row">
            <div class="col-lg-2 col-mb-2 col-md-2 col-xs-10">
                <label for="">Animal:</label>
                <input type="text" name="IDAnimal" class="form-control" value="<?php echo $AnimalSQL['id']; ?>" readonly>
            </div>
            <div class="col-lg-10 col-mb-10 col-md-10 col-xs-10">
                <label for=""></label>
                <input type="text" name="NomeAnimal" class="form-control" value="<?php echo $AnimalSQL['nome']; ?>" readonly>
            </div>
        </div>
        <div class="invisible">
          <input type="text" class="form-control" name="IDAtendimento" value="<?php echo $IDAtendimento; ?>">
        </div>
        <button class="btn btn-primary">Salvar  <i class="glyphicon glyphicon-floppy-disk"></i></button>
    </form>
</div>
<script>
$(document).ready(function(){
    $('#form').ajaxForm({
        success: function(data){
            if( data == 1 ){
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
                }, 10000); 
            }
        }
    })
})
</script>