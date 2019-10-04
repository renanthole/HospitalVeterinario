<?php
$Tabela = 'receituarios';
if(!isset($_POST['Receituario'])){

}else{

    $Receituario = $_POST['Receituario'];
    $Usuario = $_COOKIE['login'];

    $conexao->query(
        "INSERT INTO Receituarios 
        (IDAtendimentos, Texto, Ativo, Finalizado, UsuarioCadastro, DataDocumento)
        VALUES
        ('$IDAtendimento', '$Receituario', 1, 1, '$Usuario', NOW())
        ");

echo '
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

<div class="col-sm-3 col-md-2 sidebar">
  <ul class="nav nav-sidebar">
    <!--<li class="active"><a href="#">Overview <span class="sr-only">(current)</span></a></li>-->
    <?php
    $HistoricoSQL = $conexao->query(
      "SELECT r.DataDocumento, u.Nome AS NomeMedico FROM receituarios r
       INNER JOIN usuarios u ON u.Usuario = r.UsuarioCadastro
      "
    
    );
    while($Historico = mysqli_fetch_array($HistoricoSQL)){
      echo '
      <li><a href="#">'.$Historico['NomeMedico'].' - '.$Historico['DataDocumento'].'</a></li>';
    }
    ?>
  </ul>
</div>

<form action="#" method="POST">
<br />
    <div class="row">
        <div class="col-lg-12 mb-4">
            <label for="">Receituário:</label>
            <textarea name="Receituario" class="form-control" cols="30" rows="10"></textarea>
        </div>
    </div>
    <br />
    <button class="btn btn-primary">Salvar  <i class="glyphicon glyphicon-floppy-disk"></i></button>
</form>