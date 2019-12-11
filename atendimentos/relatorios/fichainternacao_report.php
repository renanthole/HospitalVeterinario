<?php

require('../../fpdf/fpdf.php');
require('../../classes/conexao.php');

$IDDocumento = $_GET['Documento'];

$Receituario = $conexao->query(
    "SELECT r.*, a.ID AS IDAnimal, a.Nome AS NomeAnimal, rc.IDEspecies AS EspecieAnimal, a.Sexo AS SexoAnimal, a.Peso AS PesoAnimal, a.Pelagem AS PelagemAnimal,
     a.DataNascimento AS DataNascimento, a.IDRacas AS RacaAnimal, c.Nome AS NomeCliente, c.Telefone AS TelefoneCliente, m.DataInicio AS DataInicio, m.DataAlta AS DataAlta,
     e.Nome AS NomeEspecie, rc.Nome AS NomeRaca, u.Nome AS NomeMedico, YEAR(FROM_DAYS(TO_DAYS(NOW())-TO_DAYS(a.DataNascimento))) AS IdadeAnimal
    FROM
    fichainternacao r
    INNER JOIN atendimentos m ON m.ID = r.IDAtendimentos
    INNER JOIN animais a ON a.ID = m.IDAnimal
    INNER JOIN racas rc ON rc.ID = a.IDRacas
    INNER JOIN especies e ON e.ID = rc.IDEspecies
    INNER JOIN clientes c ON c.ID = a.IDClientes
    INNER JOIN funcionarios u ON u.ID = m.IDMedico
    WHERE r.ID = '$IDDocumento'
    ");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->setFont('Arial', 'B', '16');
$pdf->Cell(190,10,utf8_decode('Ficha de Internação'),0,0,"C");
$pdf->Ln(15);

/*$pdf->setFont('Arial', 'I', 10);
$pdf->Cell(50,5,utf8_decode('Horário chegada:'), 0, 0, 'J');
$pdf->Cell(50,5,utf8_decode('Horário Saída:'), 0, 0, 'J');
$pdf->Cell(80,5,utf8_decode('Telefone:'), 0, 0, 'J');
$pdf->Ln();*/

$pdf->setFont('Arial', 'I', 10);
foreach($Receituario as $Ficha){

    if($Ficha['SexoAnimal'] == 1){
        $SexoAnimal = 'Macho';
    }else{
        $SexoAnimal = 'Fêmea';
    }

    
        require('./cabecalho.php'); //Todas as informações do paciente e do cliente

        $pdf->Ln();
        $pdf->setFont('Times', '', 10);

        $pdf->Cell(180,5,utf8_decode("Ficha de Internação:"),0,1,'J');
        $pdf->MultiCell(0,5,utf8_decode($Ficha['Descricao']),0,'J');
        $pdf->Ln();
        $pdf->Cell(0,0,'',1,1,'');
        

}

$pdf->Output();

?>