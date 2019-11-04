<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDMedico = $_POST['ID'];

        $MedicoSQL = mysqli_fetch_assoc($conexao->query("SELECT ID, Nome, CRMV FROM funcionarios WHERE ID = '$IDMedico'"));

        echo json_encode(array('ID' => $MedicoSQL['ID'], 'Nome' => $MedicoSQL['Nome'], 'CRMV' => $MedicoSQL['CRMV']));

    }
?>