<?php

require('../../fpdf/fpdf.php');
require('../../classes/conexao.php');

$FichaClinica = $conexao->query(
    "SELECT f.*, a.ID AS IDAnimal, a.Nome AS NomeAnimal, a.IDEspecies AS EspecieAnimal, a.Sexo AS SexoAnimal, a.Peso AS PesoAnimal, a.Pelagem AS PelagemAnimal,
     a.DataNascimento AS DataNascimento, a.IDRacas AS RacaAnimal, c.Nome AS NomeCliente, c.Telefone AS TelefoneCliente, t.QueixaPrincipal AS QueixaPrincipal,
     t.TR AS TR, t.FC AS FC, t.FR AS FR, t.TPC AS TPC, t.MR AS MR, t.Hidratacao AS Hidratacao, m.DataInicio AS DataInicio, m.DataAlta AS DataAlta,
     e.Nome AS NomeEspecie, r.Nome AS NomeRaca, f.OutrosSintomas AS OutrosSistemas, u.Nome AS NomeMedico
    FROM
    fichaclinica f
    INNER JOIN triagens t ON t.ID = f.IDTriagens
    INNER JOIN atendimentos m ON m.ID = f.IDAtendimentos
    INNER JOIN animais a ON a.ID = m.IDAnimal
    INNER JOIN especies e ON e.ID = a.IDEspecies
    INNER JOIN racas r ON r.ID = a.IDRacas
    INNER JOIN clientes c ON c.ID = a.IDClientes
    INNER JOIN usuarios u ON u.ID = m.IDMedico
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

        //$pdf->setFont('Times', '', 5);
        $pdf->SetY(72);
        $pdf->MultiCell(180,15,utf8_decode("Queixa Principal: \n".$Ficha['QueixaPrincipal'].""),1,'J');

        $pdf->SetY(103);
        $pdf->MultiCell(180,15,utf8_decode("Queixa Atual:\n ".$Ficha['QueixaAtual'].""),1,'J');

        $pdf->SetY(134);
        $pdf->MultiCell(180,15,utf8_decode("Outros Sistemas: \n".$Ficha['OutrosSistemas'].""),1,'J');

        $pdf->SetY(165); //+35
        $pdf->MultiCell(180,15,utf8_decode("Manejo Geral: \n".$Ficha['ManejoGeral'].""),1,'J');

        $pdf->SetY(196);
        $pdf->MultiCell(180,15,utf8_decode("Saúde Pregressa: \n".$Ficha['SaudePregressa'].""),1,'J');

        $pdf->SetY(227);
        $pdf->MultiCell(180,15,utf8_decode("Queixas Adicionais: \n".$Ficha['QueixasAdicionais'].""),1,'J');

        $pdf->SetY(258);
        $pdf->MultiCell(180,5,utf8_decode("Veterinário Responsável: \n".$Ficha['NomeMedico'].""),1,'J');


}

$pdf->Output();

?>