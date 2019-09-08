<?php
    require('../classes/conexao.php');

    if(isset($_POST['CPF'])){

        $CPFCliente = $_POST['CPF'];


    $SQL = $conexao->query("SELECT * FROM clientes WHERE CPF = '$CPFCliente'");

    if(mysqli_num_rows($SQL)>0)
        echo json_encode(array('CPF' => 'CPF já cadastrado'));
    else
        echo json_encode(array('CPF' => ''));

    }
    if(isset($_POST['RG'])){

        $RGCliente = $_POST['RG'];

    $SQL = $conexao->query("SELECT * FROM clientes WHERE RG = '$RGCliente'");

    if(mysqli_num_rows($SQL)>0)
        echo json_encode(array('RG' => 'RG já cadastrado'));
    else
        echo json_encode(array('RG' => ''));

    }
?>