<?php
include("../classes/conexao.php");

function retorna($matricula, $conexao){

	$LeitosSQL = "SELECT * FROM leitos
	WHERE Nome = '$matricula' AND Ativo = 1 LIMIT 1";
	$Leitos = mysqli_query($conexao, $LeitosSQL);
	if($Leitos->num_rows){
		$row_Leitos = mysqli_fetch_assoc($Leitos);
		$valores['IDLeito'] = $row_Leitos['ID'];
	}else{
		$valores['NomeLeito'] = 'Motivo de Alta não encontrado';
	}
	return json_encode($valores);

}

if(isset($_GET['NomeLeito'])){
	echo retorna($_GET['NomeLeito'], $conexao);
}
?>