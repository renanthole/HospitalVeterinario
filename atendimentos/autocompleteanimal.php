<?php
require("../classes/conexao.php");

$q = strtolower($_GET["q"]);
if (!$q) return;

    $AnimaisSQL = $conexao->query("SELECT * FROM animais WHERE Nome LIKE '%$q%'") or die("Erro teste");
    
    while($Animais = mysqli_fetch_array($AnimaisSQL)){
        $teste = $Animais['Nome'];
        echo  "$teste\n";
    }

?>