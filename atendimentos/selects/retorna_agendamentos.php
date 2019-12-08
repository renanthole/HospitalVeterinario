<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDAgendamento = $_POST['ID'];

        $AgendamentoSQL = mysqli_fetch_assoc($conexao->query(
            "SELECT ag.*, a.ID AS IDAnimal, a.Nome AS Animal, e.Nome AS Especie, r.Nome AS Raca,
             c.ID AS IDCliente, c.Nome AS Cliente, c.CPF AS CPFCliente, 
             f.Nome AS Medico, f.ID AS IDMedico, f.CRMV AS CRMV,
             m.ID AS IDMotivo, m.Nome AS NomeMotivo
             FROM agendamentos ag
             INNER JOIN animais a ON a.ID = ag.IDAnimais
             INNER JOIN clientes c ON c.ID = a.IDClientes
             INNER JOIN especies e ON e.ID = a.IDEspecies
             INNER JOIN racas r ON r.ID = a.IDRacas
             INNER JOIN funcionarios f ON f.ID = ag.IDMedicos
             INNER JOIN motivoagendamentos m ON m.ID = ag.IDMotivoAgendamento
             WHERE ag.ID = '$IDAgendamento'"));

        echo json_encode(array(
            'IDAgendamento' => $AgendamentoSQL['ID'], 
            'IDAnimal' => $AgendamentoSQL['IDAnimal'],
            'NomeAnimal' => $AgendamentoSQL['Animal'],
            'EspecieAnimal' => $AgendamentoSQL['Especie'],
            'RacaAnimal' => $AgendamentoSQL['Raca'],
            'IDCliente' => $AgendamentoSQL['IDCliente'],
            'NomeCliente' => $AgendamentoSQL['Cliente'],
            'CPFCliente' => $AgendamentoSQL['CPFCliente'],
            'IDMedico' => $AgendamentoSQL['IDMedico'],
            'CRMV' => $AgendamentoSQL['CRMV'],
            'NomeMedico' => $AgendamentoSQL['Medico'],
            'DataAgendamento' => $AgendamentoSQL['DataAgendamento'],
            'HoraAgendamento' => $AgendamentoSQL['HoraAgendamento'],
            'IDMotivo' => $AgendamentoSQL['IDMotivo'],
            'NomeMotivo' => $AgendamentoSQL['NomeMotivo'],
            ));

    }
?>