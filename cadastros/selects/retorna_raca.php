<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDRaca = $_POST['ID'];

        $RacaSQL = mysqli_fetch_assoc($conexao->query("SELECT ID, Nome FROM racas WHERE ID = '$IDRaca'"));

        echo json_encode(array('ID' => $RacaSQL['ID'], 'Nome' => $RacaSQL['Nome']));

    }
?>