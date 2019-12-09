<?php
$AtendimentoSQL = $conexao->query(
    "SELECT ate.ID, ate.DataInicio, a.Nome AS Animal, c.Nome AS Cliente, t.Nome AS TipoAtendimento
     FROM atendimentos ate
     INNER JOIN animais a ON a.ID = ate.IDAnimal
     INNER JOIN clientes c ON c.ID = a.IDClientes
     INNER JOIN tipoatendimento t ON t.ID = ate.IDTipoAtendimento");
?>