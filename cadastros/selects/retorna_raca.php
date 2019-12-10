<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDRaca = $_POST['ID'];

        $RacaSQL = mysqli_fetch_assoc($conexao->query(
            "SELECT r.ID AS IDRaca, r.Nome AS NomeRaca, e.Nome AS NomeEspecie 
             FROM racas r 
             INNER JOIN especies e ON e.ID = r.IDEspecies
             WHERE r.ID = '$IDRaca'"));

        echo json_encode(array('ID' => $RacaSQL['IDRaca'], 'NomeRaca' => $RacaSQL['NomeRaca'], 'NomeEspecie' => $RacaSQL['NomeEspecie']));

    }
?>