<?php 
      $IDAtendimento = $_GET['Atendimento'];
      require('../classes/conexao.php');
?>
<?php
$Tabela = 'fichainternacao';
  if(isset($_POST['FichaInternado'])){
    $FichaInternado = strtoupper($_POST['FichaInternado']);
    $Usuario = $_COOKIE['login'];
    $conexao->query(
      "INSERT INTO fichainternacao 
       (IDAtendimentos, Descricao, DataDocumento, UsuarioCadastro, Ativo)
       VALUES
       ('$IDAtendimento', '$FichaInternado', NOW(), '$Usuario', 1)
      ");

    echo '
    <br />
    <div class="alert alert-success" role="alert">
        Salvo!
    </div>
    <script>
    setTimeout(function(){
        window.location.href="./atendimento.php?Atendimento='.$IDAtendimento.'"
    }, 4000);
    </script>';
  }
?>
<?php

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
}
?>
<form action="#" method="POST">
<br />
  <label for="">Ficha de Internação</label>
  <textarea name="FichaInternado" class="form-control" cols="30" rows="10"></textarea>
  <br />
  <button class="btn btn-primary">Salvar <i class="glyphicon glyphicon-floppy-disk"></i></button>
</form>