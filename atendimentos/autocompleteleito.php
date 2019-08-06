<?php
require("../classes/conexao.php");

$q = strtolower($_GET["q"]);
if (!$q) return;

    $LeitosSQL = $conexao->query("SELECT * FROM leitos WHERE Nome LIKE '%$q%'") or die("Erro teste");
    
    while($Leitos = mysqli_fetch_array($LeitosSQL)){
        $teste = $Leitos['Nome'];
        echo  "$teste\n";
    }

?>