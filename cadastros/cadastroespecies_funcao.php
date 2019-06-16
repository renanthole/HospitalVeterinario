<?php

    require('../classes/conexao.php');

    $especie = $_POST['Nome'];

    $EspecieSQL = $conexao->query("SELECT * FROM especies WHERE Nome = '$especie'");

    if(mysqli_num_rows($EspecieSQL) >= 1){
        echo '<script>alert("Espécie já cadastrada");window.location.href="./cadastroespecies.php"</script>';
    }else{

        $conexao->query("INSERT INTO especies (Nome) VALUES ('$especie')");

        header("Location:./especies.php");
    }

?>