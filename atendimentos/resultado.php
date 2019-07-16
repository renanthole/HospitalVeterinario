<?php
include("../classes/conexao.php");

function retorna($matricula){
	$ClienteSQL = "SELECT * FROM clientes WHERE Nome = '$matricula' LIMIT 1";
	$Cliente = mysqli_query($conexao, $ClienteSQL);
	if($Cliente->num_rows){
		$row_Cliente = mysqli_fetch_assoc($Cliente);
		$valores['IDCliente'] = $row_Cliente['ID'];
	}else{
		$valores['NomeCliente'] = 'Cliente não encontrado';
	}
	return json_encode($valores);

}

if(isset($_GET['NomeCliente'])){
	echo retorna($_GET['NomeCliente'], $conexao);
}
?>