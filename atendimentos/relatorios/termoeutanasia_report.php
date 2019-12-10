<?php
require('../../fpdf/fpdf.php');
require('../../classes/conexao.php');
$IDAtendimento = $_GET['Documento'];


$Termo = $conexao->query(
    "SELECT ate.ID AS IDAtendimento, c.Nome AS NomeCliente, c.RG AS RGCliente, a.Nome AS NomeAnimal, e.Nome AS NomeEspecie, ate.IDAnimal AS IDAnimal
     FROM atendimentos ate
     INNER JOIN animais a ON a.ID = ate.IDAnimal
     INNER JOIN racas r ON r.ID = a.IDRacas
     INNER JOIN especies e ON e.ID = r.IDEspecies
     INNER JOIN clientes c ON c.ID = a.IDClientes
     WHERE ate.ID = '$IDAtendimento'
    ");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->setFont('Arial', 'B', '16');
$pdf->Cell(190,10,utf8_decode('Termo de Autorização para Eutanásia:'),0,0,"C");
$pdf->Ln(15);

/*$pdf->setFont('Arial', 'I', 10);
$pdf->Cell(50,5,utf8_decode('Horário chegada:'), 0, 0, 'J');
$pdf->Cell(50,5,utf8_decode('Horário Saída:'), 0, 0, 'J');
$pdf->Cell(80,5,utf8_decode('Telefone:'), 0, 0, 'J');
$pdf->Ln();*/

$pdf->setFont('Arial', 'I', 10);
foreach($Termo as $Ficha){

        $Data = date("d/m/Y");

        $pdf->Ln();
        $pdf->setFont('Times', '', 10);

        $pdf->Cell(180,5,utf8_decode(""),0,1,'J');
        $pdf->MultiCell(0,5,utf8_decode("Eu, ".$Ficha['NomeCliente']." portador do RG: ".$Ficha['RGCliente'].", autorizo a eutanásia do animal: ".$Ficha['NomeAnimal'].", da espécie: ".$Ficha['NomeEspecie'].", RGHV: ".$Ficha['IDAnimal'].", da minha propriedade."),0,'J');
        $pdf->Ln();
        $pdf ->MultiCell(0,5,utf8_decode("Declaro ainda que isento a instituição de qualquer responsabilidade legal, bem como aos profissionais que nela atuam, em razão do destino dado ao animal.
Estou Ciente que o procedimento não é gratuito."),0,'J');
        $pdf->Ln(10);
        $pdf->MultiCell(0,10,"Votuporanga, ".$Data,0,'R');
        $pdf->Ln(20);
        $pdf->MultiCell(80,20,'','B','');
        //$pdf->Ln();
        $pdf->MultiCell(80,20,utf8_decode('Assinatura do Responsável'), 0,'C');
        //$pdf->Cell(0,0,'',1,1,'');
        

}

$pdf->Output();

?>