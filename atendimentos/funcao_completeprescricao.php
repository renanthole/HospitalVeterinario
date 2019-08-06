<?php
include("../classes/conexao.php");

function retorna($matricula, $conexao){

	$ItemSQL = "SELECT * FROM itensprescricao
	WHERE Nome = '$matricula' AND Ativo = 1 LIMIT 1";
	$Item = mysqli_query($conexao, $ItemSQL);
	if($Item->num_rows){
		$row_Item = mysqli_fetch_assoc($Item);
		$valores['IDItem'] = $row_Item['ID'];
	}else{
		$valores['NomeItem'] = 'Motivo de Alta não encontrado';
	}
	return json_encode($valores);

}

if(isset($_GET['NomeItem'])){
	echo retorna($_GET['NomeItem'], $conexao);
}
?>