<?php
require('../classes/conexao.php');

$tipo = $_POST['TipoDeUso'];
$nome = $_POST['Nome'];
$unidade = $_POST['Unidade'];
$descricao = $_POST['Descricao'];
$posologia = $_POST['Posologia'];
$custo = $_POST['Custo'];
$venda = $_POST['PrecoVenda'];

    $login = $_COOKIE['login'];

    $Usuario = mysqli_fetch_array($conexao->query("SELECT * FROM usuarios WHERE Email = '$login'"));
    $IDUsuario = $Usuario['ID'];

    $conexao->query("INSERT INTO 
    medicamentos 
    (`IDTipoUso`, `Nome`, `Descricao`, `IDUnidades`, `Posologia`, `Custo`, `PrecoVenda`, `DataInclusao`, `IDUsuarios`, `Ativo`) 
    VALUES 
    ('$tipo', '$nome', '$descricao', '$unidade', '$posologia', '$custo', '$venda', NOW(), '$IDUsuario', 1)");

    header("Location:./medicamentos.php");

?>