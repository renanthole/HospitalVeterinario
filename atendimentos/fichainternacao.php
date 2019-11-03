<?php 
      $IDAtendimento = $_GET['Atendimento'];
      require('../classes/conexao.php');
?>

<?php
/*
$HistoricoSQL = $conexao->query("SELECT f.DataDocumento, u.Nome AS NomeMedico FROM fichainternacao f
                                 INNER JOIN usuarios u ON u.Usuario = f.UsuarioCadastro");
if(mysqli_num_rows($HistoricoSQL)>0){
echo '
    <div class="col-sm-3 col-md-2 sidebar">
      <ul class="nav nav-sidebar">
        <li class="active">Histórico <span class="sr-only">(current)</span></li>';


        while($Historico = mysqli_fetch_array($HistoricoSQL)){
          echo '
          <li><a href="#">'.$Historico['NomeMedico'].' - '.date('d/m/Y', strtotime($Historico['DataDocumento'])).'</a></li>';
        }


echo '
      </ul>
    </div>';
}*/
?>
<div class="container-fluid">
  <h3>Ficha de Internação</h3>
<div class="alert alert-primary hidden" role="alert" id="alertSucesso">
  Inserido com sucesso
</div>
<div class="alert alert-primary hidden" role="alert" id="alertErro">
  Já existe uma <a href="">Ficha de Internação</a> para este atendimento.
</div>
<form action="funcoes/fnc_insere_fichainternacao.php" id="form" method="POST">
  <label for="">Ficha de Internação</label>
  <textarea name="FichaInternado" class="form-control" cols="30" rows="10"></textarea>
  <div class="invisible">
    <input type="text" class="form-control" name="IDAtendimento" value="<?php echo $IDAtendimento; ?>">
  </div>
  <button class="btn btn-primary">Salvar <i class="glyphicon glyphicon-floppy-disk"></i></button>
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