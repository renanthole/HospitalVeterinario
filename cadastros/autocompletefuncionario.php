<?php
require("../classes/conexao.php");

$q = strtolower($_GET["q"]);
if (!$q) return;

    $ClientesSQL = $conexao->query("SELECT * FROM funcionarios WHERE Nome LIKE '%$q%'") or die("Erro teste");
    
    while($Clientes = mysqli_fetch_array($ClientesSQL)){
        $teste = $Clientes['Nome'];
        echo  "$teste\n";
    }

?>