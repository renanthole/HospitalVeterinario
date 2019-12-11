<?php
    require('../../classes/conexao.php');

    if(isset($_POST['NomeItem'])){
        $NomeItem = $_POST['NomeItem'];
        $IDMedicamento = $_POST['IDMedicamento'];
        $IDExame = $_POST['IDExame'];

        $conexao->query(
            "INSERT INTO itensprescricao 
            (IDMedicamentos, IDExames, Nome, Ativo) 
            VALUES 
            ('$IDMedicamento', '$IDExame', '$NomeItem', 1)");
        echo '1';
    }else{
        echo '0';
    }
?>