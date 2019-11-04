<?php

require('../../fpdf/fpdf.php');
require('../../classes/conexao.php');

$IDDocumento = $_GET['Documento'];

$Termo = $conexao->query(
    "SELECT a.ID AS IDAnimal, a.Nome AS NomeAnimal, a.IDEspecies AS EspecieAnimal, a.Sexo AS SexoAnimal, a.Peso AS PesoAnimal, a.Pelagem AS PelagemAnimal,
     a.DataNascimento AS DataNascimento, a.IDRacas AS RacaAnimal, c.Nome AS NomeCliente, c.Telefone AS TelefoneCliente, m.DataInicio AS DataInicio, m.DataAlta AS DataAlta,
     e.Nome AS NomeEspecie, rc.Nome AS NomeRaca, u.Nome AS NomeMedico, YEAR(FROM_DAYS(TO_DAYS(NOW())-TO_DAYS(a.DataNascimento))) AS IdadeAnimal
    FROM
    atendimentos m
    INNER JOIN animais a ON a.ID = m.IDAnimal
    INNER JOIN especies e ON e.ID = a.IDEspecies
    INNER JOIN racas rc ON rc.ID = a.IDRacas
    INNER JOIN clientes c ON c.ID = a.IDClientes
    INNER JOIN funcionarios u ON u.ID = m.IDMedico
    WHERE m.ID = '$IDDocumento'
    ");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->setFont('Arial', 'B', '12');
$pdf->Cell(0,10,utf8_decode('TERMO DE RESPONSABILIDADE DE EXAMES/INTERNAÇÃO E ATO CIRÚRGICO'),0,0,"C");
$pdf->Ln(15);

/*$pdf->setFont('Arial', 'I', 10);
$pdf->Cell(50,5,utf8_decode('Horário chegada:'), 0, 0, 'J');
$pdf->Cell(50,5,utf8_decode('Horário Saída:'), 0, 0, 'J');
$pdf->Cell(80,5,utf8_decode('Telefone:'), 0, 0, 'J');
$pdf->Ln();*/

$pdf->setFont('Arial', 'I', 10);
foreach($Termo as $Ficha){

    if($Ficha['SexoAnimal'] == 1){
        $SexoAnimal = 'Macho';
    }else{
        $SexoAnimal = 'Fêmea';
    }

    $pdf->MultiCell(50,5,"RGHV: \n".$Ficha['IDAnimal']."",1,'J');
    $pdf->SetY(25);
    $pdf->SetX(60);
    $pdf->MultiCell(130,5,utf8_decode("Proprietário: \n".$Ficha['NomeCliente'].""),1,'J');

    $pdf->Ln();

    $pdf->MultiCell(50,10,"Animal: \n".$Ficha['NomeAnimal']."",1,'J');
    $pdf->SetY(40);
    $pdf->SetX(60);
    $pdf->MultiCell(50,5,utf8_decode("Espécie: \n".$Ficha['NomeEspecie'].""),1,'J');
    $pdf->SetY(40);
    $pdf->SetX(110);
    $pdf->MultiCell(30,5,utf8_decode("Idade: \n".$Ficha['IdadeAnimal']." Anos"),1,'J');
    $pdf->SetY(40);
    $pdf->SetX(140);
    $pdf->MultiCell(30,5,utf8_decode("Sexo: \n".$SexoAnimal.""),1,'J');
    $pdf->SetY(40);
    $pdf->SetX(170);
    $pdf->MultiCell(20,5,utf8_decode("Peso: \n".$Ficha['PesoAnimal'].""),1,'J');

    $pdf->SetY(50);
    $pdf->SetX(60);
    $pdf->MultiCell(50,5,utf8_decode("Pelagem: \n".$Ficha['PelagemAnimal'].""),1,'J');
    $pdf->SetY(50);
    $pdf->SetX(110);
    $pdf->MultiCell(60,5,utf8_decode("Raça: \n".$Ficha['NomeRaca'].""),1,'J');
    $pdf->SetY(50);
    $pdf->SetX(170);
    $pdf->MultiCell(20,5,utf8_decode("Data: \n".date("d/m/Y").""),1,'J');

        $pdf->Ln();
        $pdf->setFont('Times', '', 10);

        $pdf->MultiCell(0,5,utf8_decode(
            '
                Eu autorizo o animal acima identificado para que seja submetido a todo e qualquer tratamento médico-veterinário, seja eles exames, cirurgia (s), internações e outros procedimentos considerados terapeuticamente e/ou diagnosticamente recomendáveis e indispensáveis à sua recuperação, manifestando, ainda, o meu consentimento para anestesia-lo se preciso for tendo plena e inequivocamente dos riscos.
            Declaro ter sido cientificado pelo médico veterinário que lhe assiste sobre o tratamento indicado, de suas possíveis complicações e alterações que podem ser necessárias, como o que estou plenamente de acordo, dando-lhe total autonomia para a adoção de todos os procedimentos destinados à cura do animal e esclarecendo que nenhuma garantia ou certeza foram dadas com relação aos resultados dos tratamentos.
            Assim, assumo total responsabilidade financeira por todas as despesas que venham a ser necessárias e advindas da internação deste animal, cujo total representa a quantia líquida, certa e exigível, nos termos do Art. 784. III, e para todos os fins do Art. 824 e seguintes, todos do Código de Processo Civil.
            Enfim, manifesto a minha plena ciência e concordância de que sendo conferida a alta hospitalar do animal, o hospital enviará notificação por escrito, concedendo o prazo máximo e improrrogável de 07 (sete) dias para que seja providenciada a sua retirada. Transcorrido o prazo mencionado, poderá o hospital interpretar tal omissão como ato de abandono, podendo assim proceder o hospital proporcionar a ele o destino que melhor lhe convir.
            Tutor ciente das recomendações e obrigatoriedades relacionadas ao pós-operatório. (Medicações, limpeza da ferida cirúrgica uso de colar elisabetano, e retorno para retirada de pontos)
            '
        ),0,'J');
        $pdf->Ln();
        $pdf->Cell(0,0,'',1,1,'');

        $pdf->Ln(30);
        $pdf->Cell(60,0,'',1,1,'C');
        $pdf->Cell(0,5,utf8_decode('Tutor/Proprietário ou Responsável'),0,0,'C');
        

}

$pdf->Output();

?>