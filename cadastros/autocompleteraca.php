<?php
require("../classes/conexao.php");

$q = strtolower($_GET["q"]);
if (!$q) return;

    $RacasSQL = $conexao->query("SELECT * FROM racas WHERE Nome LIKE '%$q%'") or die("Erro teste");
    
    while($Racas = mysqli_fetch_array($RacasSQL)){
        $teste = $Racas['Nome'];
        echo  "$teste\n";
    }

?>