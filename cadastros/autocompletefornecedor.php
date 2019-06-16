<?php
require("../classes/conexao.php");

$q = strtolower($_GET["q"]);
if (!$q) return;

    $FornecedoresSQL = $conexao->query("SELECT * FROM fornecedores WHERE NomeFantasia LIKE '%$q%'") or die("Erro teste");
    
    while($Fornecedores = mysqli_fetch_array($FornecedoresSQL)){
        $teste = $Fornecedores['NomeFantasia'];
        echo  "$teste\n";
    }

?>