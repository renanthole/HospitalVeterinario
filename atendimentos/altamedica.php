<?php 
    $IDAtendimento = $_GET['Atendimento'];
    require('../classes/conexao.php');
?>
<script>
    function Retorno(){
        if(document.getElementById('cb_retorno').checked){
            window.onload = $('#ip_retorno').show();
        }else{
            window.onload = $('#ip_retorno').hide();
        }
    }
</script>
<?php

if(!isset($_POST['NomeMotivoAltas'])){

}else{
    $MotivoAltas = $_POST['IDMotivoAltas'];
    $DataRetorno = $_POST['DataRetorno'];
    $IDAtendimento;

    $conexao->query(
        "UPDATE atendimentos SET
         IDMotivoAlta = '$MotivoAltas',
         DataAlta = NOW(),
         Ativo = 0
         WHERE ID = '$IDAtendimento'
        ");

    $Leito = mysqli_fetch_assoc($conexao->query("SELECT * FROM atendimentos WHERE ID = '$IDAtendimento'"));
    $IDLeito = $Leito['IDLeitos'];

    $conexao->query(
        "UPDATE leitos SET
         Disponivel = 1
         WHERE ID = '$IDLeito'
        ");

    echo '
    <br />
    <div class="alert alert-success" role="alert">
        Salvo!
    </div>
    <script>
    setTimeout(function(){
        window.location.href="./listaatendimentos.php"
    }, 4000);
    </script>';
}

?>
<form action="" method="POST">
    <div class="form-row">
        <div class="col-md-8">
            <label for="">Motivo da Alta:</label>
            <input type="text" name="NomeMotivoAltas" class="form-control" id="inputMotivoAlta">
        </div>
        <div class="col-md-2">
            <div class="invisible">
                <input type="text" name="IDMotivoAltas" class="form-control" readonly>
            </div>
        </div>
    </div>
    <br />
    <div class="form-row">
        <div class="col-md-2">
            <label for="">Agendar Retorno?</label>
            <input type="checkbox" name="" id="cb_retorno" class="form-control" onclick="Retorno()" checked>
        </div>
        <div class="col-md-2">
            <div id="ip_retorno">
                <label for="">Data do Retorno:</label>
                <input type="date" name="DataRetorno" class="form-control">
            </div>
        </div>
    </div>
    <br /><br />
    <button class="btn btn-primary">Salvar</button>
</form>