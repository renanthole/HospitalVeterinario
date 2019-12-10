<?php
    $ExamesSQL = $conexao->query(
        "SELECT p.ID, an.Nome AS Animal, p.DataDocumento AS DataSolicitacao, f.Nome AS Medico FROM itprescrito it
         INNER JOIN itensprescricao ip ON ip.ID = it.IDItemPrescrito
         INNER JOIN prescricoes p ON p.ID = it.IDPrescricoes
         INNER JOIN atendimentos a ON a.ID = p.IDAtendimentos
         INNER JOIN animais an ON an.ID = a.IDAnimal
         INNER JOIN funcionarios f ON f.ID = a.IDMedico
         WHERE ip.IDExames IS NOT NULL
        ")
?>