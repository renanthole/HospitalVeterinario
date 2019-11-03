<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDEspecie = $_POST['ID'];

        $EspecieSQL = mysqli_fetch_assoc($conexao->query("SELECT ID, Nome FROM especies WHERE ID = '$IDEspecie'"));

        echo json_encode(array('ID' => $EspecieSQL['ID'], 'Nome' => $EspecieSQL['Nome']));

    }
?>