<?php
    require('../../classes/conexao.php');

    if(isset($_POST['ID'])){
        $IDFuncionario = $_POST['ID'];

        $FuncionarioSQL = mysqli_fetch_assoc($conexao->query("SELECT ID, Nome FROM funcionarios WHERE ID = '$IDFuncionario'"));

        echo json_encode(array('ID' => $FuncionarioSQL['ID'], 'Nome' => $FuncionarioSQL['Nome']));

    }
?>