<?php
        $horaInicio = substr($Ficha['DataInicio'], 11,5); 
        $pdf->MultiCell(50,5,"Horario Chegada: \n".$horaInicio."",1,'J');
        $pdf->SetY(25);
        $pdf->SetX(60);
        $pdf->MultiCell(50,5,"Horario Saida: \n".$horaInicio."",1,'J');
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
        $pdf->MultiCell(30,5,utf8_decode("Idade: \n".$Ficha['IdadeAnimal']." Anos"),1,'J');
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
        $pdf->MultiCell(20,5,utf8_decode("Data: \n".date("d/m/Y").""),1,'J');



?>