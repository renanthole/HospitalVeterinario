<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDItem = $_POST['ID'];

        $ItemSQL = mysqli_fetch_assoc($conexao->query("SELECT ID, Nome FROM itensprescricao WHERE ID = '$IDItem' AND Ativo = 1"));

        echo json_encode(array('ID' => $ItemSQL['ID'], 'Nome' => $ItemSQL['Nome']));

    }
?>