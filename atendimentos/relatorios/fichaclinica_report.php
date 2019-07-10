<?php

require('../../fpdf/fpdf.php');
require('../../classes/conexao.php');

$FichaClinica = $conexao->query(
    "SELECT f.*, a.ID AS IDAnimal, a.Nome AS NomeAnimal, a.IDEspecies AS EspecieAnimal, a.Sexo AS SexoAnimal, a.Peso AS PesoAnimal, a.Pelagem AS PelagemAnimal,
     a.DataNascimento AS DataNascimento, a.IDRacas AS RacaAnimal, c.Nome AS NomeCliente, c.Telefone AS TelefoneCliente, t.QueixaPrincipal AS QueixaPrincipal,
     t.TR AS TR, t.FC AS FC, t.FR AS FR, t.TPC AS TPC, t.MR AS MR, t.Hidratacao AS Hidratacao, m.DataInicio AS DataInicio, m.DataAlta AS DataAlta, e.Nome AS NomeEspecie, r.Nome AS NomeRaca
    FROM
    fichaclinica f
    INNER JOIN triagens t ON t.ID = f.IDTriagens
    INNER JOIN atendimentos m ON m.ID = f.IDAtendimentos
    INNER JOIN animais a ON a.ID = m.IDAnimal
    INNER JOIN especies e ON e.ID = a.IDEspecies
    INNER JOIN racas r ON r.ID = a.IDRacas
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

$pdf->setFont('Arial', 'I', 10);
foreach($FichaClinica as $Ficha){

    if($Ficha['SexoAnimal'] == 1){
        $SexoAnimal = 'Macho';
    }else{
        $SexoAnimal = 'Fêmea';
    }

    
        $pdf->MultiCell(50,5,"Horario Chegada: \n".$Ficha['DataInicio']."",1,'J');
        $pdf->SetY(25);
        $pdf->SetX(60);
        $pdf->MultiCell(50,5,"Horario Saida: \n".$Ficha['DataInicio']."",1,'J');
        $pdf->SetY(25);
        $pdf->SetX(110);
        $pdf->MultiCell(80,5,"Telefone: \n".$Ficha['TelefoneCliente']."",1,'J');

        $pdf->SetY(35);
        $pdf->MultiCell(50,5,"RGHV: \n".$Ficha['IDAnimal']."",1,'J');
        $pdf->SetY(35);
        $pdf->SetX(60);
        $pdf->MultiCell(130,5,utf8_decode("Proprietário: \n".$Ficha['NomeCliente'].""),1,'J');

        $pdf->Ln();

        $pdf->MultiCell(50,10,"Animal: \n".$Ficha['NomeAnimal']."",1,'J');
        $pdf->SetY(50);
        $pdf->SetX(60);
        $pdf->MultiCell(50,5,utf8_decode("Espécie: \n".$Ficha['NomeEspecie'].""),1,'J');
        $pdf->SetY(50);
        $pdf->SetX(110);
        $pdf->MultiCell(30,5,utf8_decode("Idade: \n".$Ficha['DataNascimento'].""),1,'J');
        $pdf->SetY(50);
        $pdf->SetX(140);
        $pdf->MultiCell(30,5,utf8_decode("Sexo: \n".$SexoAnimal.""),1,'J');
        $pdf->SetY(50);
        $pdf->SetX(170);
        $pdf->MultiCell(20,5,utf8_decode("Peso: \n".$Ficha['PesoAnimal'].""),1,'J');

        $pdf->SetY(60);
        $pdf->SetX(60);
        $pdf->MultiCell(50,5,utf8_decode("Pelagem: \n".$Ficha['PelagemAnimal'].""),1,'J');
        $pdf->SetY(60);
        $pdf->SetX(110);
        $pdf->MultiCell(60,5,utf8_decode("Raça: \n".$Ficha['NomeRaca'].""),1,'J');
        $pdf->SetY(60);
        $pdf->SetX(170);
        $pdf->MultiCell(20,5,utf8_decode("Data: \n".$Ficha['DataAlta'].""),1,'J');


        $pdf->SetY(75);
        $pdf->MultiCell(180,15,utf8_decode("QueixaPrincipal: \n".$Ficha['QueixaPrincipal'].""),1,'J');

}

$pdf->Output();

?>