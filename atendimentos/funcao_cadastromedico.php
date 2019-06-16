<?php
include("../classes/conexao.php");

function retorna($matricula, $conexao){

	$MedicoSQL = "SELECT u.Nome AS Medico, u.ID AS ID, f.CRMV AS CRMV, t.ID AS TipoFuncionario FROM usuarios u
	INNER JOIN funcionarios f ON f.ID = u.IDFuncionario
	INNER JOIN tipofuncionarios t ON f.IDTipoFuncionarios = t.ID
	WHERE u.Nome = '$matricula' AND f.IDTipoFuncionarios = 13 OR f.IDTipoFuncionarios = 1 LIMIT 1";
	$Medico = mysqli_query($conexao, $MedicoSQL);
	if($Medico->num_rows){
		$row_Medico = mysqli_fetch_assoc($Medico);
		$valores['IDMedico'] = $row_Medico['ID'];
		$valores['CRMVMedico'] = $row_Medico['CRMV'];
	}else{
		$valores['NomeMedico'] = 'Medico não encontrado';
	}
	return json_encode($valores);

}

if(isset($_GET['NomeMedico'])){
	echo retorna($_GET['NomeMedico'], $conexao);
}
?>