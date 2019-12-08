<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDMotivo = $_POST['ID'];

        $MotivoSQL = mysqli_fetch_assoc($conexao->query("SELECT ID, Nome FROM motivoagendamentos WHERE ID = '$IDMotivo'"));

        echo json_encode(array('ID' => $MotivoSQL['ID'], 'Nome' => $MotivoSQL['Nome']));

    }
?>