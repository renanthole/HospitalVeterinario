<?php
include("../classes/conexao.php");

function retorna($matricula, $conexao){
	$ClientesSQL = "SELECT * FROM funcionarios WHERE nome = '$matricula' LIMIT 1";
	$Cliente = mysqli_query($conexao, $ClientesSQL);
	if($Cliente->num_rows){
		$row_Cliente = mysqli_fetch_assoc($Cliente);
		$valores['IDFuncionario'] = $row_Cliente['ID'];
	}else{
		$valores['NomeFuncionario'] = 'Cliente não encontrado';
	}
	return json_encode($valores);
}

if(isset($_GET['NomeFuncionario'])){
	echo retorna($_GET['NomeFuncionario'], $conexao);
}
?>