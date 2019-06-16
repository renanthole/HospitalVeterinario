<?php
require('../classes/conexao.php');

$nome = $_POST['Nome'];
$descricao = $_POST['Descricao'];
$doses = $_POST['NumeroDoses'];
$tipointervalo = $_POST['TipoIntervalo'];
$intervalo = $_POST['Intervalo'];
$revacinacao = $_POST['Revacinacao'];

$login = $_COOKIE['login'];

$Usuario = mysqli_fetch_array($conexao->query("SELECT * FROM usuarios WHERE Email = '$login'"));
$IDUsuario = $Usuario['ID'];

$conexao->query("INSERT INTO vacinas 
(`Nome`, `Descricao`, `NumeroDoses`, `IntervaloDoses`, `TipoIntervaloVacinas`, `RevacinacaoAtual`, `DataInclusao`, `UsuarioInclusao`)
VALUES
('$nome', '$descricao', '$doses', '$intervalo', '$tipointervalo', '$revacinacao', NOW(), '$IDUsuario')");

header("Location:./vacinas.php");

?>