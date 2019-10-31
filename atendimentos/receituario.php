<?php
$IDAtendimento = $_GET['Atendimento'];
require('../classes/conexao.php');
if(isset($_POST['Receituario'])){
  $Receituario = $_POST['Receituario'];
  $Usuario = $_COOKIE['login'];

  $conexao->query(
      "INSERT INTO Receituarios 
      (IDAtendimentos, Texto, Ativo, Finalizado, UsuarioCadastro, DataDocumento)
      VALUES
      ('$IDAtendimento', '$Receituario', 1, 1, '$Usuario', NOW())
      ");
      
echo '1';
}


?>
<?php
$HistoricoSQL = $conexao->query(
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
}
?>

<form action="#" id="form" method="POST">
<br />
    <div class="row">
        <div class="col-lg-12 mb-4">
            <label for="">Receituário:</label>
            <textarea name="Receituario" class="form-control" id="CampoReceita" cols="30" rows="10"></textarea>
        </div>
    </div>
    <br />
    <button class="btn btn-primary">Salvar  <i class="glyphicon glyphicon-floppy-disk"></i></button>
</form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script>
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
    url: '#',
    method: 'POST',
    data: $('#form').serialize(),
    success: function(data){
      if(data == '1'){
        alert('Sucesso');
      }else{
        alert('Errou');
      }
    }
  })
</script>
