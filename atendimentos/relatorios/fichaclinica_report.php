<?php

require('../../fpdf/fpdf.php');
require('../../classes/conexao.php');

$IDDocumento = $_GET['Documento'];

$FichaClinica = $conexao->query(
    "SELECT f.*, a.ID AS IDAnimal, a.Nome AS NomeAnimal, a.IDEspecies AS EspecieAnimal, a.Sexo AS SexoAnimal, a.Peso AS PesoAnimal, a.Pelagem AS PelagemAnimal,
     a.DataNascimento AS DataNascimento, a.IDRacas AS RacaAnimal, c.Nome AS NomeCliente, c.Telefone AS TelefoneCliente, t.QueixaPrincipal AS QueixaPrincipal,
     t.TR AS TR, t.FC AS FC, t.FR AS FR, t.TPC AS TPC, t.MR AS MR, t.Hidratacao AS Hidratacao, m.DataInicio AS DataInicio, m.DataAlta AS DataAlta,
     e.Nome AS NomeEspecie, r.Nome AS NomeRaca, f.OutrosSintomas AS OutrosSistemas, u.Nome AS NomeMedico, YEAR(FROM_DAYS(TO_DAYS(NOW())-TO_DAYS(a.DataNascimento))) AS IdadeAnimal
    FROM
    fichaclinica f
    INNER JOIN triagens t ON t.ID = f.IDTriagens
    INNER JOIN atendimentos m ON m.ID = f.IDAtendimentos
    INNER JOIN animais a ON a.ID = m.IDAnimal
    INNER JOIN especies e ON e.ID = a.IDEspecies
    INNER JOIN racas r ON r.ID = a.IDRacas
    INNER JOIN clientes c ON c.ID = a.IDClientes
    INNER JOIN usuarios u ON u.ID = m.IDMedico
    WHERE f.ID = '$IDDocumento'
    ");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->setFont('Arial', 'B', '16');
$pdf->Cell(190,10,utf8_decode('Ficha Clinica'),0,0,"C");
$pdf->Ln(15);

/*$pdf->setFont('Arial', 'I', 10);
$pdf->Cell(50,5,utf8_decode('Horário chegada:'), 0, 0, 'J');
$pdf->Cell(50,5,utf8_decode('Horário Saída:'), 0, 0, 'J');
$pdf->Cell(80,5,utf8_decode('Telefone:'), 0, 0, 'J');
$pdf->Ln();*/

$pdf->setFont('Arial', 'I', 10);
foreach($FichaClinica as $Ficha){

    if($Ficha['SexoAnimal'] == 1){
        $SexoAnimal = 'Macho';
    }else{
        $SexoAnimal = 'Fêmea';
    }

    
        require('./cabecalho.php'); //Todas as informações do paciente e do cliente

        $pdf->Ln();
        $pdf->setFont('Times', '', 10);

        $pdf->Cell(180,5,utf8_decode("Queixa Principal:"),0,1,'J');
        $pdf->MultiCell(0,5,utf8_decode($Ficha['QueixaPrincipal']),0,'J');
        $pdf->Ln();
        $pdf->Cell(0,0,'',1,1,'');

        $pdf->Cell(180,5,utf8_decode("Queixa Atual:"),0,1,'J');
        $pdf->MultiCell(0,5,utf8_decode($Ficha['QueixaAtual']),0,'L');
        $pdf->Ln();
        $pdf->Cell(0,0,'',1,1,'');

        $pdf->Cell(180,5,utf8_decode("Outros Sistemas:"),0,1,'J');
        $pdf->MultiCell(0,5,utf8_decode($Ficha['OutrosSistemas']),0,'J');
        $pdf->Ln();
        $pdf->Cell(0,0,'',1,1,'');

        $pdf->Cell(180,5,utf8_decode("Manejo Geral:"),0,1,'J');
        $pdf->MultiCell(0,5,utf8_decode($Ficha['ManejoGeral']),0,'J');
        $pdf->Ln();
        $pdf->Cell(0,0,'',1,1,'');

        $pdf->Cell(180,5,utf8_decode("Saúde Pregressa:"),0,1,'J');
        $pdf->MultiCell(0,5,utf8_decode($Ficha['SaudePregressa']),0,'J');
        $pdf->Ln();
        $pdf->Cell(0,0,'',1,1,'');

        $pdf->Cell(180,5,utf8_decode("Queixas Adicionais:"),0,1,'J');
        $pdf->MultiCell(0,5,utf8_decode($Ficha['QueixasAdicionais']),0,'J');
        $pdf->Ln();

        $pdf->MultiCell(0,5,utf8_decode("Veterinário Responsável: \n".$Ficha['NomeMedico'].""),1,'J');
        $pdf->Ln();

        $pdf->Cell(0,5,utf8_decode("Exames físicos:"),'B',1,'J');
        $pdf->Cell(30,5,utf8_decode("TR: ".$Ficha['TR'].""),'BL',0,'J');
        $pdf->Cell(30,5,utf8_decode("FC: ".$Ficha['FC'].""),'B',0,'J');
        $pdf->Cell(30,5,utf8_decode("FR: ".$Ficha['FR'].""),'B',0,'J');
        $pdf->Cell(30,5,utf8_decode("TPC: ".$Ficha['TPC'].""),'B',0,'J');
        $pdf->Cell(30,5,utf8_decode("MR: ".$Ficha['MR'].""),'B',0,'J');
        $pdf->Cell(40,5,utf8_decode("Hidratação: ".$Ficha['Hidratacao'].""),'BR',1,'J');

        $pdf->Cell(30,5,utf8_decode("1 - Pulso Arterial:"),'RTL',0,'J');
        $pdf->Cell(40,5,utf8_decode("2 - Estado Nutricional:"),'RTL',0,'J');
        $pdf->Cell(35,5,utf8_decode("3 - Comportamento:"),'RTL',0,'J');
        $pdf->Cell(30,5,utf8_decode("4 - Mucosas:"),'RTL',0,'J');
        $pdf->Cell(55,5,utf8_decode("5 - Nível de Consciência:"),'RTL',0,'J');
        $pdf->Ln();
        $pdf->Cell(30,5,utf8_decode($Ficha['PulsoArterial']),'RBL','J');
        $pdf->Cell(40,5,utf8_decode($Ficha['EstadoNutricional']),'RBL','J');
        $pdf->Cell(35,5,utf8_decode($Ficha['Comportamento']),'RBL','J');
        $pdf->Cell(30,5,utf8_decode($Ficha['Mucosas']),'RBL','J');
        $pdf->Cell(55,5,utf8_decode($Ficha['NivelConsciencia']),'RBL','J');

        $pdf->Ln();

        $pdf->Cell(30,5,utf8_decode("6 - Cavidade Oral:"),'RTL',0,'J');
        $pdf->Cell(30,5,utf8_decode("7 - Ectoparasitas:"),'RTL',0,'J');
        $pdf->Cell(50,5,utf8_decode("8 - Postura e Movimentação:"),'RTL',0,'J');
        $pdf->Cell(30,5,utf8_decode("9 - Abdome:"),'RTL',0,'J');
        $pdf->Cell(50,5,utf8_decode("10 - Pele e Anexos:"),'RTL',0,'J');
        $pdf->Ln();
        $pdf->Cell(30,5,utf8_decode($Ficha['CavidadeOral']),'RBL','J');
        $pdf->Cell(30,5,utf8_decode($Ficha['Ectoparasitas']),'RBL','J');
        $pdf->Cell(50,5,utf8_decode($Ficha['PosturaMovimentacao']),'RBL','J');
        $pdf->Cell(30,5,utf8_decode($Ficha['Abdome']),'RBL','J');
        $pdf->Cell(50,5,utf8_decode($Ficha['PeleAnexos']),'RBL','J');

        $pdf->Ln();

        $pdf->Cell(30,5,utf8_decode("11 - Linfático:"),'RTL',0,'J');
        $pdf->Cell(30,5,utf8_decode("12 - Orelhas:"),'RTL',0,'J');
        $pdf->Cell(30,5,utf8_decode("13 - Olhos:"),'RTL',0,'J');
        $pdf->Cell(30,5,utf8_decode("14 - Resiratório:"),'RTL',0,'J');
        $pdf->Cell(40,5,utf8_decode("15 - Circulatório:"),'RTL',0,'J');
        $pdf->Cell(30,5,utf8_decode("16 - Digestório:"),'RTL',0,'J');
        $pdf->Ln();
        $pdf->Cell(30,5,utf8_decode($Ficha['Linfatico']),'RBL','J');
        $pdf->Cell(30,5,utf8_decode($Ficha['Orelhas']),'RBL','J');
        $pdf->Cell(30,5,utf8_decode($Ficha['Olhos']),'RBL','J');
        $pdf->Cell(30,5,utf8_decode($Ficha['Respiratorio']),'RBL','J');
        $pdf->Cell(40,5,utf8_decode($Ficha['Circulatorio']),'RBL','J');
        $pdf->Cell(30,5,utf8_decode($Ficha['Digestorio']),'RBL','J');

        $pdf->Ln();

        $pdf->Cell(40,5,utf8_decode("17 - Urinário:"),'RTL',0,'J');
        $pdf->Cell(40,5,utf8_decode("18 - Genital:"),'RTL',0,'J');
        $pdf->Cell(55,5,utf8_decode("19 - Locomotor:"),'RTL',0,'J');
        $pdf->Cell(55,5,utf8_decode("20 - Nervoso:"),'RTL',0,'J');
        $pdf->Ln();
        $pdf->Cell(40,5,utf8_decode($Ficha['Urinario']),'RBL','J');
        $pdf->Cell(40,5,utf8_decode($Ficha['Genital']),'RBL','J');
        $pdf->Cell(55,5,utf8_decode($Ficha['Locomotor']),'RBL','J');
        $pdf->Cell(55,5,utf8_decode($Ficha['Nervoso']),'RBL','J');


}

$pdf->Output();

?>