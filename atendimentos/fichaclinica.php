<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
	<link href="../css/bootstrap.min.css" rel="stylesheet">
	<link href="../css/font-awesome.min.css" rel="stylesheet">
	<link href="../css/datepicker3.css" rel="stylesheet">
	<link href="../css/styles.css" rel="stylesheet">
	
	<!--Custom Font-->
	<link href="https://fonts.googleapis.com/css?family=Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
	<!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->
<?php
$IDAtendimento = $_GET['Atendimento'];
require('../classes/conexao.php');
$Tabela = 'fichaclinica';
if(!isset($_POST['QueixaAtual'])){

}else{

    $QueixaAtual = $_POST['QueixaAtual'];
    $OutrosSistemas = $_POST['OutrosSistemas'];
    $ManejoGeral = $_POST['ManejoGeral'];
    $SaudePregressa = $_POST['SaudePregressa'];
    $QueixasAdicionais = $_POST['QueixasAdicionais'];
    $PulsoArterial = $_POST['PulsoArterial'];
    $EstadoNutricional = $_POST['EstadoNutricional'];
    $Comportamento = $_POST['Comportamento'];
    $Mucosas = $_POST['Mucosas'];
    $NivelConsciencia = $_POST['NivelConsciencia'];
    $CavidadeOral = $_POST['CavidadeOral'];
    $Ectoparasitas = $_POST['Ectoparasitas'];
    $PosturaMovimentacao = $_POST['PosturaMovimentacao'];
    $Abdome = $_POST['Abdome'];
    $PeleAnexos = $_POST['PeleAnexos'];
    $Linfatico = $_POST['Linfatico'];
    $Orelhas = $_POST['Orelhas'];
    $Olhos = $_POST['Olhos'];
    $Respiratorio = $_POST['Respiratorio'];
    $Circulatorio = $_POST['Circulatorio'];
    $Digestorio = $_POST['Digestorio'];
    $Urinario = $_POST['Urinario'];
    $Genital = $_POST['Genital'];
    $Locomotor = $_POST['Locomotor'];
    $Nervoso = $_POST['Nervoso'];
    $IDAtendimento;
    $Usuario = $_COOKIE['login'];
    $QueixaPrincipal = $_POST['QueixaPrincipal'];
    $TR = $_POST['TR'];
    $FC = $_POST['FC'];
    $FR = $_POST['FR'];
    $TPC = $_POST['TPC'];
    $MR = $_POST['MR'];
    $Hidratacao = $_POST['Hidratacao'];

    $VerificaSQL = $conexao->query(
        "SELECT * FROM fichaclinica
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
            "INSERT INTO fichaclinica 
            (`IDAtendimentos`, `QueixaPrincipal`, `TR`, `FC`, `FR`, `TPC`, `MR`, `Hidratacao`, `QueixaAtual`, `OutrosSintomas`, `ManejoGeral`, `SaudePregressa`,
             `QueixasAdicionais`, `PulsoArterial`, `EstadoNutricional`, `Comportamento`, `Mucosas`, `NivelConsciencia`,
             `CavidadeOral`, `Ectoparasitas`, `PosturaMovimentacao`, `Abdome`, `PeleAnexos`, `Linfatico`, `Orelhas`, `Olhos`, `Respiratorio`, `Circulatorio`,
             `Digestorio`, `Urinario`, `Genital`, `Locomotor`, `Nervoso`, `Ativo`, `DataDocumento`, `UsuarioCadastro`, `Finalizado`) 
            VALUES 
            ('$IDAtendimento', '$QueixaPrincipal', '$TR', '$FC', '$FR', '$TPC', '$MR', '$Hidratacao', '$QueixaAtual', '$OutrosSistemas', '$ManejoGeral', '$SaudePregressa', '$QueixasAdicionais', '$PulsoArterial', '$EstadoNutricional',
             '$Comportamento', '$Mucosas', '$NivelConsciencia', '$CavidadeOral', '$Ectoparasitas', '$PosturaMovimentacao', '$Abdome', '$PeleAnexos', '$Linfatico', '$Orelhas', '$Olhos',
             '$Respiratorio', '$Circulatorio', '$Digestorio', '$Urinario', '$Genital', '$Locomotor', '$Nervoso', 1, NOW(), '$Usuario', 1)");
    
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
}


?>
<?php
/*
$HistoricoSQL = $conexao->query(
    "SELECT f.DataDocumento, u.Nome AS NomeMedico FROM fichaclinica f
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
    <form action="#" method="POST">
        <br />
        <div class="row">
            <div class="col-lg-12">
                <label for="">Queixa Principal:</label>
                <textarea name="QueixaPrincipal" class="form-control" cols="30" rows="5"></textarea>
            </div>
        </div>
        <br />
        <div class="row">
            <div class="col-lg-2 mb-2">
                <label for="">TR: <button type="button" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Tooltip on top">Tooltip on top</button> </label>
                <input type="number" step="any" class="form-control" name="TR">
            </div>
            <div class="col-lg-2">
                <label for="">FC:</label>
                <input type="number" step="any" class="form-control" name="FC">
            </div>
            <div class="col-lg-2">
                <label for="">FR:</label>
                <input type="number" step="any" class="form-control" name="FR">
            </div>
            <div class="col-lg-2">
                <label for="">TPC:</label>
                <input type="number" step="any" class="form-control" name="TPC">
            </div>
            <div class="col-lg-2">
                <label for="">MR:</label>
                <input type="number" step="any" class="form-control" name="MR">
            </div>
            <div class="col-lg-2">
                <label for="">Hidratação:</label>
                <select name="Hidratacao" class="form-control">
                    <option value="+">+</option>
                    <option value="++">++</option>
                    <option value="+++">+++</option>
                </select>
            </div>
        </div>
        <br />
        <div class="row">
            <div class="col-lg-12">
                <label for="">Queixa Atual:</label>
                <textarea name="QueixaAtual" class="form-control" cols="30" rows="4"></textarea>
            </div>
        </div>
        <br />
        <div class="row">
            <div class="col-lg-12">
                <label for="">Outros Sistemas:</label>
                <textarea name="OutrosSistemas" class="form-control" cols="30" rows="9"></textarea>
            </div>
        </div>
        <br />
        <div class="row">
            <div class="col-lg-12">
                <label for="">Manejo Geral:</label>
                <textarea name="ManejoGeral" class="form-control" cols="30" rows="6"></textarea>
            </div>
        </div>
        <br />
        <div class="row">
            <div class="col-lg-12">
                <label for="">Saúde Pregressa:</label>
                <textarea name="SaudePregressa" class="form-control" cols="30" rows="2"></textarea>
            </div>
        </div>
        <br />
        <div class="row">
            <div class="col-lg-12">
                <label for="">Queixas Adicionais:</label>
                <textarea name="QueixasAdicionais" class="form-control" cols="30" rows="4"></textarea>
            </div>
        </div>
        <br />
        <div class="row">
            <div class="col-lg-2">
                <label for="">Pulso Arterial:</label>
                <select name="PulsoArterial" class="form-control">
                    <option value="Regular">Regular</option>
                    <option value="Irregular">Irregular</option>
                    <option value="Filiforme">Filiforme</option>
                    <option value="Fraco">Fraco</option>
                    <option value="Normal">Normal</option>
                    <option value="Outro">Outro</option>
                </select>
            </div>
            <div class="col-lg-3">
                <label for="">Estado Nutricional:</label>
                <select name="EstadoNutricional" class="form-control">
                    <option value="Caquetico">Caquético</option>
                    <option value="Magro">Magro</option>
                    <option value="Normal">Normal</option>
                    <option value="Obeso">Obeso</option>
                    <option value="MuitoObeso">MuitoObeso</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Comportamento:</label>
                <select name="Comportamento" class="form-control">
                    <option value="Apatico">Apático</option>
                    <option value="Docil">Dócil</option>
                    <option value="Inqueto">Inqueto</option>
                    <option value="Medroso">Medroso</option>
                    <option value="Agressivo">Agressivo</option>
                    <option value="Agitado">Agitado</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Mucosas:</label>
                <select name="Mucosas" class="form-control">
                    <option value="Rosadas">Rosadas</option>
                    <option value="Congestas">Congestas</option>
                    <option value="Hiperemicas">Hiperêmicas</option>
                    <option value="Cianoticas">Cianóticas</option>
                    <option value="Ictericas">Ictéricas</option>
                    <option value="Palidas">Pálidas</option>
                </select>
            </div>
            <div class="col-lg-3">
                <label for="">Nível de Consciência:</label>
                <select name="NivelConsciencia" class="form-control">
                    <option value="Alerta">Alerta</option>
                    <option value="Deprimido">Deprimido</option>
                    <option value="Estupor">Estupor</option>
                    <option value="Coma">Coma</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Cavidade Oral:</label>
                <select name="CavidadeOral" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Ectoparasitas:</label>
                <select name="Ectoparasitas" class="form-control">
                    <option value="Nao">Não</option>
                    <option value="Sim">Sim</option>
                </select>
            </div>
            <div class="col-lg-3">
                <label for="">Postura e Movimentação:</label>
                <select name="PosturaMovimentacao" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Abdome:</label>
                <select name="Abdome" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-3">
                <label for="">Pele e Anexos:</label>
                <select name="PeleAnexos" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Linfático:</label>
                <select name="Linfatico" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Orelhas:</label>
                <select name="Orelhas" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Olhos:</label>
                <select name="Olhos" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Respiratório:</label>
                <select name="Respiratorio" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Circulatório:</label>
                <select name="Circulatorio" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Digestório:</label>
                <select name="Digestorio" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Urinário:</label>
                <select name="Urinario" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Genital:</label>
                <select name="Genital" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Locomotor:</label>
                <select name="Locomotor" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label for="">Nervoso:</label>
                <select name="Nervoso" class="form-control">
                    <option value="Anormal">Anormal</option>
                    <option value="Normal">Normal</option>
                </select>
            </div>
        </div>
        <br />
        <br />
    </form>

</div>
<?php require('rodapeatd.php'); ?>
<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();   
});
</script>
