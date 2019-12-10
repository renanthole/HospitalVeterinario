<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDAtendimento = $_POST['ID'];

        $AtendimentoSQL = mysqli_fetch_assoc($conexao->query(
            "SELECT ag.*, a.ID AS IDAnimal, a.Nome AS Animal, e.Nome AS Especie, r.Nome AS Raca,
             c.ID AS IDCliente, c.Nome AS Cliente, c.CPF AS CPFCliente, 
             f.Nome AS Medico, f.ID AS IDMedico, f.CRMV AS CRMV,
             m.ID AS IDMotivo, m.ID AS TipoAtendimento, l.ID AS IDLeito, l.Nome AS NomeLeito
             FROM Atendimentos ag
             INNER JOIN animais a ON a.ID = ag.IDAnimal
             INNER JOIN clientes c ON c.ID = a.IDClientes
             INNER JOIN racas r ON r.ID = a.IDRacas
             INNER JOIN especies e ON e.ID = r.IDEspecies
             INNER JOIN funcionarios f ON f.ID = ag.IDMedico
             INNER JOIN tipoatendimento m ON m.ID = ag.IDTipoAtendimento
             LEFT JOIN leitos l ON l.ID = ag.IDLeitos
             WHERE ag.ID = '$IDAtendimento'
             AND ag.Ativo = 1"));

        echo json_encode(array(
            'IDAtendimento' => $AtendimentoSQL['ID'], 
            'IDAnimal' => $AtendimentoSQL['IDAnimal'],
            'NomeAnimal' => $AtendimentoSQL['Animal'],
            'EspecieAnimal' => $AtendimentoSQL['Especie'],
            'RacaAnimal' => $AtendimentoSQL['Raca'],
            'IDCliente' => $AtendimentoSQL['IDCliente'],
            'NomeCliente' => $AtendimentoSQL['Cliente'],
            'CPFCliente' => $AtendimentoSQL['CPFCliente'],
            'TipoAtendimento' => $AtendimentoSQL['TipoAtendimento'],
            'IDMedico' => $AtendimentoSQL['IDMedico'],
            'CRMV' => $AtendimentoSQL['CRMV'],
            'NomeMedico' => $AtendimentoSQL['Medico'],
            'IDLeito' => $AtendimentoSQL['IDLeito'],
            'NomeLeito' => $AtendimentoSQL['NomeLeito'],

            ));

    }
?>