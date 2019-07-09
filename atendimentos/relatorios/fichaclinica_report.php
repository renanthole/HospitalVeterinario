<?php

require('../../fpdf/fpdf.php');
require('../../classes/conexao.php');

$FichaClinica = $conexao->query(
    "SELECT f.*, a.ID AS IDAnimal, a.Nome AS NomeAnimal, a.IDEspecies AS EspecieAnimal, a.Sexo AS SexoAnimal, a.Peso AS PesoAnimal, a.Pelagem AS PelagemAnimal,
     a.DataNascimento AS DataNascimento, a.IDRacas AS RacaAnimal, c.Nome AS NomeCliente, c.Telefone AS TelefoneCliente, t.QueixaPrincipal AS QueixaPrincipal,
     t.TR AS TR, t.FC AS FC, t.FR AS FR, t.TPC AS TPC, t.MR AS MR, t.Hidratacao AS Hidratacao, m.DataInicio AS DataInicio
    FROM
    fichaclinica f
    INNER JOIN triagens t ON t.ID = f.IDTriagens
    INNER JOIN atendimentos m ON m.ID = f.IDAtendimentos
    INNER JOIN animais a ON a.ID = m.IDAnimal
    INNER JOIN clientes c ON c.ID = a.IDClientes
     
    "
);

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

foreach($FichaClinica as $Ficha){
$pdf->setFont('Arial', 'I', 10);
$pdf->Cell(180,50,
$pdf->Cell(50,5,utf8_decode('Horário chegada:'), 0, 0, 'J'),
$pdf->Cell(50,5,utf8_decode('Horário Saída:'), 0, 0, 'J'),
$pdf->Cell(80,5,utf8_decode('Telefone:'), 0, 0, 'J'),
$pdf->Ln(),
$pdf->Cell(50,5,utf8_decode($Ficha['DataInicio']), 1, 0, 'J'),
$pdf->Cell(50,5,utf8_decode($Ficha['DataInicio']), 1, 0, 'J'),
$pdf->Cell(80,5,utf8_decode($Ficha['TelefoneCliente']), 1, 0, 'J'),
$pdf->Ln(),
$pdf->Cell(50,5,utf8_decode('RGHV:'), 0, 0, 'J'),
$pdf->Cell(50,5,utf8_decode('Proprietário:'), 0, 0, 'J'),
$pdf->Ln(),
$pdf->Cell(50,5,utf8_decode($Ficha['IDAnimal']), 1, 0, 'J'),
$pdf->Cell(130,5,utf8_decode($Ficha['NomeCliente']), 1, 0, 'J'),
1,0,'J');
$pdf->Ln(5);

$pdf->Cell(0,0,
$pdf->Cell(50,10,utf8_decode('Animal:'), 0, 0, 'J'),
$pdf->Cell(50,5,utf8_decode('Espécie:'), 0, 0, 'J'),
$pdf->Cell(40,5,utf8_decode('Idade:'), 0, 0, 'J'),
$pdf->Cell(40,5,utf8_decode('Peso:'), 0, 0, 'J'),
$pdf->Ln(),
$pdf->Cell(50,10,utf8_decode($Ficha['NomeAnimal']), 1, 0, 'J'),
$pdf->Cell(50,5,utf8_decode($Ficha['EspecieAnimal']), 1, 0, 'J'),
$pdf->Cell(40,5,utf8_decode($Ficha['DataNascimento']), 1, 0, 'J'),
$pdf->Cell(40,5,utf8_decode($Ficha['PesoAnimal']), 1, 0, 'J'),
$pdf->Cell(50,10,utf8_decode('Pelagem:'), 0, 0, 'J'),
$pdf->Cell(50,5,utf8_decode('Raça:'), 0, 0, 'J'),
$pdf->Cell(40,5,utf8_decode('Data:'), 0, 0, 'J'),

1,0,'J');
}

$pdf->Output();

?>