<?php

require("../classes/conexao.php");

$IDAnimal = $_POST['IDAnimal'];
$TipoAtendimento = $_POST['TipoAtendimento'];
$IDMedico = $_POST['IDMedico'];
$Leito = $_POST['Leito'];

$conexao->query(
    "INSERT INTO atendimentos
     (IDAnimal, IDTipoAtendimento, IDMedico, IDLeitos, DataInicio, Ativo) 
     VALUES
     ('$IDAnimal', '$TipoAtendimento', '$IDMedico', '$Leito', NOW(), 1)
    ");

    echo '<script>alert("Atendimento Registrado");window.location.href="./listaatendimentos.php"</script>';

?>