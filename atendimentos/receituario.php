
<?php
require('../classes/conexao.php');
$IDAtendimento = $_GET['Atendimento'];
/*$HistoricoSQL = $conexao->query(
    "SELECT r.ID AS ID, r.DataDocumento, u.Nome AS NomeMedico FROM receituarios r
   INNER JOIN usuarios u ON u.Usuario = r.UsuarioCadastro
   WHERE IDAtendimentos = '$IDAtendimento'
  "
);
if(mysqli_num_rows($HistoricoSQL)>0){
echo '
<div class="col-sm-3 col-md-2 sidebar-fixed-right">
  <ul class="nav nav-sidebar">
    <li class="active">Histórico <span class="sr-only">(current)</span></li>';

    while($Historico = mysqli_fetch_array($HistoricoSQL)){
      $ID = $Historico['ID'];
      echo '
      <li><a href="#" id="BotaoHistorico" onclick="funcaoHistorico('.$ID.')">'.$Historico['NomeMedico'].' - '.date('d/m/Y', strtotime($Historico['DataDocumento'])).'</a></li>';
    }if(isset($_POST['id'])){
      echo 'teste';
    }
    echo '
  </ul>
</div>';
}*/

?>
<div class="container-fluid">
  <h3>Receituário</h3>
<div class="alert alert-success hidden" role="alert" id="alertSucesso">
  Inserido com sucesso
</div>
<div class="alert alert-danger hidden" role="alert" id="alertErro">
  Erro ao inserir registro
</div>
<form action="funcoes/fnc_insere_receituario.php" id="form" method="POST">
    <div class="row">
        <div class="col-lg-12 mb-4">
            <label for="">Receituário:</label>
            <textarea name="Receituario" class="form-control" id="CampoReceita" cols="30" rows="10"></textarea>
        </div>
    </div>
    <div class="invisible">
      <input type="text" class="form-control" name="IDAtendimento" value="<?php echo $IDAtendimento; ?>">
    </div>
    <button class="btn btn-primary">Salvar  <i class="glyphicon glyphicon-floppy-disk"></i></button>
</form>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
  function funcaoHistorico(id){
      $.ajax({
        url: 'selects/selectReceituario.php',
        method: 'POST',
        data: { 'ID' : id },
        success: function(data){
          console.log(data);
          $('#CampoReceita').text(data).prop( "readonly", true );
        }
      });
  }

  $('#form').ajaxForm({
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
