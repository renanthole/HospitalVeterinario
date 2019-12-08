<?php
$AgendamentosSQL = $conexao->query(
    "SELECT ag.ID, ag.DataAgendamento, ag.HoraAgendamento, a.Nome AS Animal, c.Nome AS Cliente,
     m.ID AS IDMotivo, m.Nome AS NomeMotivo
     FROM agendamentos ag
     INNER JOIN animais a ON a.ID = ag.IDAnimais
     INNER JOIN clientes c ON c.ID = a.IDClientes
     INNER JOIN motivoagendamentos m ON m.ID = ag.IDMotivoAgendamento");
?>