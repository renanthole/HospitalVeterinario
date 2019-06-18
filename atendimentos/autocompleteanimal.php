<?php
require("../classes/conexao.php");

$q = strtolower($_GET["q"]);

if (!$q) return;

$IDCliente = $_GET['cliente'];

    $AnimaisSQL = $conexao->query("SELECT * FROM animais WHERE Nome LIKE '%$q%' AND IDClientes = '$IDCliente'") or die("Erro teste");
    
    while($Animais = mysqli_fetch_array($AnimaisSQL)){
        /*$IDAnimal = $Animais['IDClientes'];
        
        $AnimalCliente = mysqli_fetch_array($conexao->query(
            "SELECT a.Nome AS NomeAnimal, c.ID FROM animais a
            LEFT JOIN clientes c ON c.ID = a.IDClientes
            WHERE a.IDClientes = '$IDAnimal'
            "));*/

        $teste = $Animais['Nome'];
        echo  "$teste\n";
    }

?>