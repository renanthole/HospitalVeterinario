<?php
require('../classes/conexao.php');

if(isset($_POST['Usuario'])){ 

    $usuarioPostado = $_POST['Usuario'];

    $sql = $conexao->query("SELECT * FROM usuarios WHERE Usuario = '$usuarioPostado'");

    if(mysqli_num_rows($sql)>0)
        echo json_encode(array('Usuario' => 'Ja existe um usuário cadastrado com este email')); 
    else
        echo json_encode(array('Usuario' => ''));
}
?>