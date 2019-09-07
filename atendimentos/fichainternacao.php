<?php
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
<form action="#" method="POST">
<br />
  <label for="">Ficha de Internação</label>
  <textarea name="FichaInternado" class="form-control" cols="30" rows="10"></textarea>
  <br />
  <button class="btn btn-primary">Salvar <i class="glyphicon glyphicon-floppy-disk"></i></button>
</form>