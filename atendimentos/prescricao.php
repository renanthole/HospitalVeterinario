<?php 
      $IDAtendimento = $_GET['Atendimento'];
      require('../classes/conexao.php');
?>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script language="text/javascript">
    $('#formPrescricao').ajaxForm({
        success: function(data){
            if(data == 0){
                alert('Erro!');
            }else{
                alert('Passou');
            }
        }
    })
</script>
<form action="#" method="POST" id="formPrescricao">
<div class="row">
  <div class="col-md-2 mb-4">
    <label for="">ID:</label>
    <input type="text" class="form-control" name="IDItemPrescrever" required>
  </div>
  <div class="col-md-10 mb-4">
    <label for="">Nome:</label>
    <input type="text" class="form-control" name="NomeItemPrescrever">
  </div>
</div>
</form>
<form action="#" method="POST">
<br />
  <label for="">Prescrição:</label>
  <textarea name="Prescricao" class="form-control" cols="30" rows="10"></textarea>
  <br />
  <button class="btn btn-primary">Salvar</button>
</form>