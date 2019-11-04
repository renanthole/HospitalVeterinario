<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDAnimal = $_POST['ID'];

        $AnimalSQL = mysqli_fetch_assoc($conexao->query(
            "SELECT a.ID, a.Nome, e.Nome AS NomeEspecie, r.Nome AS NomeRaca FROM animais a
             INNER JOIN especies e ON e.ID = a.IDEspecies
             INNER JOIN racas r ON r.ID = a.IDRacas
             WHERE a.ID = '$IDAnimal'"));

        echo json_encode(array('IDAnimal' => $AnimalSQL['ID'], 'NomeAnimal' => $AnimalSQL['Nome'], 'EspecieAnimal' => $AnimalSQL['NomeEspecie'], 'RacaAnimal' => $AnimalSQL['NomeRaca']));

    }
?>