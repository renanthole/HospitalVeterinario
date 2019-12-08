<?php

require('../../fpdf/fpdf.php');
require('../../classes/conexao.php');

$DataInicio = $_POST['DataInicio'];
$DataFim = $_POST['DataFim'];
$TipoAtendimento = $_POST['TipoAtendimento'];
$IDAnimal = $_POST['IDAnimal'];

$Atendimentos = $conexao->query(
    "SELECT a.ID, a.DataInicio, an.Nome AS Animal, f.Nome AS Medico, c.Nome AS Cliente
     FROM atendimentos a
     INNER JOIN animais an ON an.ID = a.IDAnimal
     INNER JOIN clientes c ON c.ID = an.IDClientes
     INNER JOIN funcionarios f ON f.ID = a.IDMedico
     WHERE (a.IDAnimal = '$IDAnimal'
     OR    a.IDTipoAtendimento = '$TipoAtendimento'
     OR    a.DataInicio BETWEEN '$DataInicio' AND '$DataFim')
    ");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->setFont('Arial', 'B', '16');
$pdf->Cell(190,10,utf8_decode('Atendimentos'),0,0,"C");
$pdf->Ln(15);

$pdf->setFont('Arial', 'I', 10);
$pdf->Cell(15,5,utf8_decode("ID"),0,0,'J');
$pdf->Cell(25,5,utf8_decode("Animal"),0,0,'J');
$pdf->Cell(60,5,utf8_decode("Cliente"),0,0,'J');
$pdf->Cell(30,5,utf8_decode("Data"),0,0,'J');
$pdf->Cell(45,5,utf8_decode("Medico"),0,0,'J');

$pdf->Ln();

$pdf->setFont('Arial', 'I', 10);
foreach($Atendimentos as $Ficha){

    $Data = date('d/m/Y', strtotime($Ficha['DataInicio']));
    
    $pdf->setFont('Times', '', 10);

    $pdf->Cell(15,5,utf8_decode($Ficha['ID']),0,'J');
    $pdf->Cell(25,5,utf8_decode($Ficha['Animal']),0,'J');
    $pdf->Cell(60,5,utf8_decode($Ficha['Cliente']),0,'J');
    $pdf->Cell(30,5,utf8_decode($Data),0,'J');
    $pdf->Cell(45,5,utf8_decode($Ficha['Medico']),0,'J');
    $pdf->Ln();
}
$pdf->Output();
?>