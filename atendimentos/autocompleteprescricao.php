<?php
require("../classes/conexao.php");

$q = strtolower($_GET["q"]);
if (!$q) return;

    $ItemSQL = $conexao->query(
        "SELECT i.Nome AS NomeItem FROM itensprescricao i
        WHERE i.Nome LIKE '%$q%'
        ") or die("Erro teste");
    
    while($Item = mysqli_fetch_array($ItemSQL)){
        $teste = $Item['NomeItem'];
        echo  "$teste\n";
    }

?>