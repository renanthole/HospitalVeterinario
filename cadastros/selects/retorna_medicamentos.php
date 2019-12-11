<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDMedicamento = $_POST['ID'];

        $MedicamentoSQL = mysqli_fetch_assoc($conexao->query("SELECT ID, Nome FROM medicamentos WHERE ID = '$IDMedicamento'"));

        echo json_encode(array('ID' => $MedicamentoSQL['ID'], 'Nome' => $MedicamentoSQL['Nome']));

    }
?>