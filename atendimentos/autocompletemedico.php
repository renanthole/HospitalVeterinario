<?php
require("../classes/conexao.php");

$q = strtolower($_GET["q"]);
if (!$q) return;

    $UsuariosSQL = $conexao->query(
        "SELECT u.Nome AS Medico, t.ID AS TipoFuncionario FROM usuarios u
        INNER JOIN funcionarios f ON f.ID = u.IDFuncionario
        INNER JOIN tipofuncionarios t ON f.IDTipoFuncionarios = t.ID
        WHERE u.Nome LIKE '%$q%' AND f.IDTipoFuncionarios = 13 OR f.IDTipoFuncionarios = 1
        ") or die("Erro teste");
    
    while($Usuarios = mysqli_fetch_array($UsuariosSQL)){
        $teste = $Usuarios['Medico'];
        echo  "$teste\n";
    }

?>