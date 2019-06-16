<?php
include("../classes/conexao.php");

function retorna($nome, $conexao){
	$RacasSQL = "SELECT * FROM racas WHERE nome = '$nome' LIMIT 1";
	$Racas = mysqli_query($conexao, $RacasSQL);
	if($Racas->num_rows){
		$row_Racas = mysqli_fetch_assoc($Racas);
		$valores['IDRaca'] = $row_Racas['ID'];
	}else{
		$valores['Raca'] = 'Raca não encontrada';
	}
	return json_encode($valores);
}

if(isset($_GET['Raca'])){
	echo retorna($_GET['Raca'], $conexao);
}
?>