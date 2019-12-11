<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDExame = $_POST['ID'];

        $ExameSQL = mysqli_fetch_assoc($conexao->query("SELECT ID, Nome FROM exames WHERE ID = '$IDExame'"));

        echo json_encode(array('ID' => $ExameSQL['ID'], 'Nome' => $ExameSQL['Nome']));

    }
?>