<?php
include("../classes/conexao.php");

function retorna($matricula, $conexao){
	$ClientesSQL = "SELECT * FROM clientes WHERE nome = '$matricula' LIMIT 1";
	$Cliente = mysqli_query($conexao, $ClientesSQL);
	if($Cliente->num_rows){
		$row_Cliente = mysqli_fetch_assoc($Cliente);
		$valores['IDCliente'] = $row_Cliente['ID'];
		$valores['CPFCliente'] = $row_Cliente['CPF'];
	}else{
		$valores['NomeCliente'] = 'Cliente não encontrado';
	}
	return json_encode($valores);
}

if(isset($_GET['NomeCliente'])){
	echo retorna($_GET['NomeCliente'], $conexao);
}
?>