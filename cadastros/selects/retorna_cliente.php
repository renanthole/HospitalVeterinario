<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDCliente = $_POST['ID'];

        $ClienteSQL = mysqli_fetch_assoc($conexao->query("SELECT ID, Nome, CPF FROM clientes WHERE ID = '$IDCliente'"));

        echo json_encode(array('ID' => $ClienteSQL['ID'], 'Nome' => $ClienteSQL['Nome'], 'CPF' => $ClienteSQL['CPF']));

    }
?>