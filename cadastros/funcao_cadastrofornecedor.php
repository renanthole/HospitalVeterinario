<?php
include("../classes/conexao.php");

function retorna($matricula, $conexao){
	$FornecedorsSQL = "SELECT * FROM fornecedores WHERE nomefantasia = '$matricula' LIMIT 1";
	$Fornecedor = mysqli_query($conexao, $FornecedorsSQL);
	if($Fornecedor->num_rows){
		$row_Fornecedor = mysqli_fetch_assoc($Fornecedor);
		$valores['IDFornecedor'] = $row_Fornecedor['ID'];
	}else{
		$valores['NomeFornecedor'] = 'Fornecedor não encontrado';
	}
	return json_encode($valores);
}

if(isset($_GET['NomeFornecedor'])){
	echo retorna($_GET['NomeFornecedor'], $conexao);
}
?>