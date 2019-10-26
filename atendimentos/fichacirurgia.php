<?php
$IDAtendimento = $_GET['Atendimento'];
require('../classes/conexao.php');
$Tabela = 'fichacirurgica';
if(!isset($_POST['Operador'])){

}else{

$Operador = $_POST['Operador'];
$PrimeiroAssitente = $_POST['PrimeiroAssitente'];
$SegundoAssitente = $_POST['SegundoAssitente'];
$TerceiroAssitente = $_POST['TerceiroAssitente'];
$Anestesista = $_POST['AnetesistaCirurgia'];
$Inicio = $_POST['InicioCirurgia'];
$Termino = $_POST['TerminoCirurgia'];
$PreAnestesia = $_POST['PreAnestesiaCirurgia'];
$Anestesia = $_POST['AnestesiaCirurgia'];
$DiagnosticoPreOperatorio = $_POST['DiagnosticoPreOperatorio'];
$TecnicaCirurgica = $_POST['TecnicaCirurgica'];
$DiagnosticoPosOperatorio = $_POST['DiagnosticoPosOperatorio'];
$Ocorrencia = $_POST['OcorrenciaCirurgia'];
$DescricaoCirurgia = $_POST['DescricaoCirurgia'];
$IDAtendimento;
$Usuario = $_COOKIE['login'];

$VerificaSQL = $conexao->query(
    "SELECT * FROM fichacirurgica
     WHERE IDAtendimentos = '$IDAtendimento'
    ");

$Verifica = mysqli_fetch_assoc($VerificaSQL);

if(($Verifica['Ativo'] && $Verifica['Finalizado']) == 1){

    echo '
    <br />
    <div class="alert alert-danger" role="alert">
        Não é possivel criar uma nova ficha!
    </div>';

}else{

$conexao->query(
    "INSERT INTO fichacirurgica (`IDAtendimentos`, `Operador`, `PrimeiroAssistence`, `SegundoAssistence`, 
    `TerceiroAssistence`, `Anestesista`, `PreAnestesia`, `Anestesia`, `InicioCirurgia`, `TerminoCirurgia`, `DiagnosticoPreOperatorio`, `TecnicaCirurgica`, 
    `DiagnosticoPosOperatorio`, `Ocorrencia`, `DescricaoCirurgica`, `UsuarioCadastro`, `DataDocumento`, `Ativo`, `Finalizado`)
    VALUES
    ('$IDAtendimento', '$Operador', '$PrimeiroAssitente', '$SegundoAssitente', '$TerceiroAssitente', '$Anestesista', '$PreAnestesia', '$Anestesia', '$Inicio', '$Termino',
     '$DiagnosticoPreOperatorio', '$TecnicaCirurgica', '$DiagnosticoPosOperatorio', '$Ocorrencia', '$DescricaoCirurgia', '$Usuario', NOW(), 1, 1)
    ");

    echo '
    <br />
    <div class="alert alert-success" role="alert">
        Salvo!
    </div>
    <script>
    setTimeout(function(){
        window.location.href="./atendimento.php?Atendimento='.$IDAtendimento.'"
    }, 2000);
    </script>';
    }
}
?>
    <div class="col-sm-3 col-md-2 sidebar">
      <ul class="nav nav-sidebar">
        <!--<li class="active"><a href="#">Overview <span class="sr-only">(current)</span></a></li>-->
        <?php

        $HistoricoSQL = $conexao->query("SELECT * FROM $Tabela");

        while($Historico = mysqli_fetch_array($HistoricoSQL)){
          echo '
          <li><a href="#">'.$Historico['ID'].'</a></li>';
        }
        ?>


      </ul>
    </div>
<form action="#" method="POST">
<br />
    <div class="row">
        <div class="col-lg-5">
            <label for="">Operador:</label>
            <input type="text" name="Operador" class="form-control">
        </div>
        <div class="col-lg-5">
            <label for="">1º Assistente:</label>
            <input type="text" name="PrimeiroAssitente" class="form-control">
        </div>
        <div class="col-lg-5">
            <label for="">2º Assistente:</label>
            <input type="text" name="SegundoAssitente" class="form-control">
        </div>
        <div class="col-lg-5">
            <label for="">3º Assistente:</label>
            <input type="text" name="TerceiroAssitente" class="form-control">
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <label for="">Anestesista:</label>
            <input type="text" name="AnetesistaCirurgia" class="form-control">
        </div> 
        <div class="col-lg-2">
            <label for="">Início:</label>
            <input type="time" name="InicioCirurgia" class="form-control">
        </div>        
        <div class="col-lg-2">
            <label for="">Término:</label>
            <input type="time" name="TerminoCirurgia" class="form-control">
        </div>
    </div>
    <div class="row">
        <div class="col-lg-5">
            <label for="">Pré-Anestesia:</label>
            <input type="text" name="PreAnestesiaCirurgia" class="form-control">
        </div>
        <div class="col-lg-5">
            <label for="">Anestesia:</label>
            <input type="text" name="AnestesiaCirurgia" class="form-control">
        </div>
    </div>
    <div class="row">
        <div class="col-lg-10">
            <label for="">Diagnóstico pré-operatório:</label>
            <input type="text" name="DiagnosticoPreOperatorio" class="form-control">
        </div>
    </div>
    <div class="row">
        <div class="col-lg-10">
            <label for="">Técnica Cirúrgica:</label>
            <input type="text" name="TecnicaCirurgica" class="form-control">
        </div>
    </div>
    <div class="row">
        <div class="col-lg-10">
            <label for="">Diagnóstico pós-operatório:</label>
            <input type="text" name="DiagnosticoPosOperatorio" class="form-control">
        </div>
    </div>
    <div class="row">
        <div class="col-lg-10">
            <label for="">Ocorrência:</label>
            <textarea name="OcorrenciaCirurgia" class="form-control" cols="30" rows="3"></textarea>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-10">
            <label for="">Descrição Cirurgica:</label>
            <textarea name="DescricaoCirurgia" class="form-control" cols="30" rows="5"></textarea>
        </div>
    </div>
    <br />
    <button class="btn btn-primary">Salvar <i class="glyphicon glyphicon-floppy-disk"></i></button>
    <br />
</form>