<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Page Title</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" media="screen" href="main.css" />
    <script>
    $('#modal').modal('show')
    </script>
</head>
<body>

<?php
require('./cabecalho.php');

$usuario = $_COOKIE['login'];

$idcliente = $_POST['IDCliente'];
$especie = $_POST['Especie'];
$nome = $_POST['Nome'];
$datanascimento = $_POST['DataNascimento'];
$porte = $_POST['Porte'];
$raca = $_POST['IDRaca'];
$peso = $_POST['Peso'];
$sexo = $_POST['Sexo'];
$castrado = $_POST['Castrado'];

$conexao->query("INSERT INTO animais 
(IDClientes, IDEspecies, IDRacas, IDPortes, Nome, DataNascimento, Peso, Sexo, Castrado, Obito, DataCadastro, UsuarioCadastro, Ativo)
VALUES
('$idcliente', '$especie', '$raca', '$porte', '$nome', '$datanascimento', '$peso', '$sexo', '$castrado', 0, NOW(), '$usuario', 1)");

header("Location:./cadastroanimal.php");



?>
    
</body>
</html>
