<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDAnimal = $_POST['ID'];

        $AnimalSQL = mysqli_fetch_assoc($conexao->query(
                "SELECT a.ID AS IDAnimal, a.IDClientes, a.Nome AS Animal, 
                 e.ID, e.Nome AS Especie, r.ID, r.Nome AS Raca,
                 c.ID AS IDClientes, c.Nome AS NomeCliente, c.CPF
                 FROM animais a
                 INNER JOIN clientes c ON c.ID = a.IDClientes
                 INNER JOIN racas r ON r.ID = a.IDRacas
                 INNER JOIN especies e ON e.ID = r.IDEspecies
                 WHERE a.ID = '$IDAnimal'"));

        echo json_encode(array('IDAnimal' => $AnimalSQL['IDAnimal'], 'NomeAnimal' => $AnimalSQL['Animal'],
                                'EspecieAnimal' => $AnimalSQL['Especie'], 'RacaAnimal' => $AnimalSQL['Raca'],
                                'IDClientes' => $AnimalSQL['IDClientes'], 'NomeCliente' => $AnimalSQL['NomeCliente'], 'CPFCliente' => $AnimalSQL['CPF']));

    }
?>