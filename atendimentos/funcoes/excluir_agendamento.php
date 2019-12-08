<?php
require('../../classes/conexao.php');

    if(isset($_GET['Agendamento'])){
        $Agendamento = $_GET['Agendamento'];
        $conexao->query("DELETE FROM agendamentos WHERE ID = '$Agendamento'");

        echo '<script>alert("Agendamento Excluido");window.location.href="../agendamentos.php"</script>';
    }
?>
