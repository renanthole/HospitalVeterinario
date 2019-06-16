<?php

    require('../classes/conexao.php');

    $raca = $_POST['Raca'];
    $especie = $_POST['Especie'];

    $RacaSQL = $conexao->query("SELECT * FROM racas WHERE Nome = '$raca' AND IDEspecies = '$especie'");

    if(mysqli_num_rows($RacaSQL) >= 1){
        echo '<script>alert("Raça já cadastrada");window.location.href="./cadastroraca.php"</script>';
    }else{

        $conexao->query("INSERT INTO racas (IDEspecies, Nome) VALUES ('$especie', '$raca')");

        header("Location:./racas.php");
    }

?>