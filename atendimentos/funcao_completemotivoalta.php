<?php
include("../classes/conexao.php");

function retorna($matricula, $conexao){

	$MotivoAltasSQL = "SELECT * FROM motivoaltas
	WHERE Nome = '$matricula' AND Ativo = 1 LIMIT 1";
	$MotivoAltas = mysqli_query($conexao, $MotivoAltasSQL);
	if($MotivoAltas->num_rows){
		$row_MotivoAltas = mysqli_fetch_assoc($MotivoAltas);
		$valores['IDMotivoAltas'] = $row_MotivoAltas['ID'];
	}else{
		$valores['NomeMotivoAltas'] = 'Motivo de Alta não encontrado';
	}
	return json_encode($valores);

}

if(isset($_GET['NomeMotivoAltas'])){
	echo retorna($_GET['NomeMotivoAltas'], $conexao);
}
?>