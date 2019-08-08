<?php
  if(isset($_POST['Prescricao'])){
    $Prescricao = strtoupper($_POST['Prescricao']);
    $Usuario = $_COOKIE['login'];
    $conexao->query(
      "INSERT INTO prescricoes 
       (IDAtendimentos, Descricao, DataDocumento, UsuarioCadastro, Ativo)
       VALUES
       ('$IDAtendimento', '$Prescricao', NOW(), '$Usuario', 1)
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
  <label for="">Prescrição:</label>
  <textarea name="Prescricao" class="form-control" cols="30" rows="10"></textarea>
  <br />
  <button class="btn btn-primary">Salvar</button>
</form>