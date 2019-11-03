<?php

require('../../classes/conexao.php');
$Tabela = 'fichaclinica';
if(isset($_POST['QueixaAtual'])){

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
    $Atendimento = $_POST['IDAtendimento'];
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
         WHERE IDAtendimentos = '$Atendimento'
        ");

    $Verifica = mysqli_fetch_assoc($VerificaSQL);

    if(($Verifica['Ativo'] && $Verifica['Finalizado']) == 1){

        echo '0';

    }else{
        $conexao->query(
            "INSERT INTO fichaclinica 
            (`IDAtendimentos`, `QueixaPrincipal`, `TR`, `FC`, `FR`, `TPC`, `MR`, `Hidratacao`, `QueixaAtual`, `OutrosSintomas`, `ManejoGeral`, `SaudePregressa`,
             `QueixasAdicionais`, `PulsoArterial`, `EstadoNutricional`, `Comportamento`, `Mucosas`, `NivelConsciencia`,
             `CavidadeOral`, `Ectoparasitas`, `PosturaMovimentacao`, `Abdome`, `PeleAnexos`, `Linfatico`, `Orelhas`, `Olhos`, `Respiratorio`, `Circulatorio`,
             `Digestorio`, `Urinario`, `Genital`, `Locomotor`, `Nervoso`, `Ativo`, `DataDocumento`, `UsuarioCadastro`, `Finalizado`) 
            VALUES 
            ('$Atendimento', '$QueixaPrincipal', '$TR', '$FC', '$FR', '$TPC', '$MR', '$Hidratacao', '$QueixaAtual', '$OutrosSistemas', '$ManejoGeral', '$SaudePregressa', '$QueixasAdicionais', '$PulsoArterial', '$EstadoNutricional',
             '$Comportamento', '$Mucosas', '$NivelConsciencia', '$CavidadeOral', '$Ectoparasitas', '$PosturaMovimentacao', '$Abdome', '$PeleAnexos', '$Linfatico', '$Orelhas', '$Olhos',
             '$Respiratorio', '$Circulatorio', '$Digestorio', '$Urinario', '$Genital', '$Locomotor', '$Nervoso', 1, NOW(), '$Usuario', 1)");

        echo '1';
    
    }
}

?>