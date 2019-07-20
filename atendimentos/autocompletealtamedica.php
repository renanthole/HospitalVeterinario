<?php
require("../classes/conexao.php");

$q = strtolower($_GET["q"]);

if (!$q) return;

    $AltaMedicaSQL = $conexao->query("SELECT * FROM motivoaltas WHERE Nome LIKE '%$q%'") or die("Erro teste");
    
    while($AltaMedica = mysqli_fetch_array($AltaMedicaSQL)){
        $teste = $AltaMedica['Nome'];
        echo  "$teste\n";
    }
?>