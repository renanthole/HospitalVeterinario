<?php

$conexao = mysqli_connect('localhost', 'root', '') or die("Erro de conexão");
$banco = mysqli_select_db($conexao, 'hospitalveterinario');

?>