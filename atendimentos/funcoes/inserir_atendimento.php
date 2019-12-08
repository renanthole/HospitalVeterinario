<?php
require('../../classes/conexao.php');

if(isset($_GET['Agendamento'])){
$IDAgendamento = $_GET['Agendamento'];

$Agendamento = mysqli_fetch_assoc($conexao->query("SELECT * FROM agendamentos WHERE ID = '$IDAgendamento'"));

$Animal = $Agendamento['IDAnimais'];
$Medico = $Agendamento['IDMedicos'];

$conexao->query(
    "INSERT INTO atendimentos
     (IDAnimal, IDTipoAtendimento, IDMedico, DataInicio, Ativo) 
     VALUES
     ('$Animal', 4, '$Medico', NOW(), 1)
    ");

$conexao->query("UPDATE agendamentos SET Ativo = 0 WHERE ID = '$IDAgendamento'");
    echo '<script>alert("Atendimento Criado!");window.location.href="../agendamentos.php"</script>';
}
?>
