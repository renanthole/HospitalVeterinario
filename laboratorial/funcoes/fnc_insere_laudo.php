<?php
    require('../../classes/conexao.php');

    $IDPrescricao = $_POST['IDSolicitacao'];
    $Arquivo = $_FILES['ArquivoLaudo'];
    $Usuario = $_COOKIE['login'];

    $ConsultarSQL = $conexao->query("SELECT * FROM laudos WHERE IDPrescricoes = '$IDPrescricao'");

    if(mysqli_num_rows($ConsultarSQL)>0){
        echo '0';
    }else{
        if (!empty($Arquivo['name'])) {

			$tamanho = 10000000000;
			$error = array();

			if($Arquivo["size"] > $tamanho) {
					$error[4] = "O arquivo deve ter no máximo ".$tamanho." bytes";
			}
	 
			if (count($error) == 0) {
			
				preg_match("/\.(pdf|gif|bmp|png|jpg|jpeg){1}$/i", $Arquivo['name'], $ext);
				$nome_arquivo = md5(uniqid(time())) . "." . $ext[1];
				$caminho_arquivo = '../../laudos/' . $nome_arquivo;
                move_uploaded_file($Arquivo['tmp_name'], $caminho_arquivo);
                
                $conexao->query(
                    "INSERT INTO laudos
                     (IDPrescricoes, arquivo, DataCadastro, UsuarioCadastro, Ativo) 
                     VALUES
                     ('$IDPrescricao', '$nome_arquivo', NOW(), '$Usuario', 1)");
                echo '1';
            }
        }
    }
?>