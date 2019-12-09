<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDLeito = $_POST['ID'];

        $LeitoSQL = mysqli_fetch_assoc($conexao->query("SELECT ID, Nome FROM leitos WHERE ID = '$IDLeito' AND Disponivel = 1"));

        echo json_encode(array('ID' => $LeitoSQL['ID'], 'Nome' => $LeitoSQL['Nome']));

    }
?>