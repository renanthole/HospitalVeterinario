<?php
include("../classes/conexao.php");

function retorna($matricula, $conexao){

	$IDCliente = $_GET['cliente'];

	$AnimalSQL = "SELECT a.*, e.Nome AS Especie, r.Nome AS Raca FROM animais a
	INNER JOIN especies e ON e.ID = a.IDEspecies
	INNER JOIN racas r ON r.ID = a.IDRacas
	WHERE a.Nome = '$matricula' AND a.IDClientes = '$IDCliente' LIMIT 1";
	$Animal = mysqli_query($conexao, $AnimalSQL);
	if($Animal->num_rows){
		$row_Animal = mysqli_fetch_assoc($Animal);
		$valores['IDAnimal'] = $row_Animal['ID'];
		$valores['EspecieAnimal'] = $row_Animal['Especie'];
		$valores['RacaAnimal'] = $row_Animal['Raca'];
		$valores['IDCliente'] = $row_Animal['IDClientes'];
	}else{
		$valores['NomeAnimal'] = 'Animal não encontrado';
	}
	return json_encode($valores);

}

if(isset($_GET['NomeAnimal'])){
	echo retorna($_GET['NomeAnimal'], $conexao);
}
?>