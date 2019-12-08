<?php
    require('../classes/conexao.php');

    if(isset($_POST['DataAgendaMedico'])){

        $DataAgendaMedico = $_POST['DataAgendaMedico'];


    $SQL = $conexao->query("SELECT * FROM clientes WHERE CPF = '$DataAgendaMedico'");

    if(mysqli_num_rows($SQL)>0)
        echo json_encode(array('DataAgendaMedico' => 'CPF já cadastrado'));
    else
        echo json_encode(array('DataAgendaMedico' => ''));

    }
    if(isset($_POST['HoraAgendaMedico'])){

        $HoraAgendaMedico = $_POST['HoraAgendaMedico'];

    $SQL = $conexao->query("SELECT * FROM clientes WHERE RG = '$HoraAgendaMedico'");

    if(mysqli_num_rows($SQL)>0)
        echo json_encode(array('HoraAgendaMedico' => 'RG já cadastrado'));
    else
        echo json_encode(array('HoraAgendaMedico' => ''));

    }
?>