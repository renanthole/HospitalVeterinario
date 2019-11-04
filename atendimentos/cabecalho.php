<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php require('../classes/conexao.php');
          if(empty($_COOKIE['login'])){
            echo '<script>window.location.href="../login.php"</script>';
          }else{
            $Usuario = $_COOKIE['login'];
            $AcessoSQL = $conexao->query(
              "SELECT * FROM usuarios u
               INNER JOIN funcionarios f ON f.ID = u.IDFuncionario
               INNER JOIN tipofuncionarios tf ON tf.ID = f.IDTipoFuncionarios
               WHERE (tf.cadastroclientes = 0
               AND tf.cadastroanimais = 0
               AND tf.cadastrotabelas = 0
               AND tf.relatorioscadastro = 0)
              ");
              $Acesso = mysqli_fetch_assoc($AcessoSQL);
  
              if(mysqli_num_rows($AcessoSQL)>=1){
                if($Acesso['Usuario'] == $Usuario){
                  echo '<script>alert("Você não tem acesso a este módulo");window.location.href="../index.php"</script>';
                }
              }else{
                echo '';
              }
		  }
  	?>
	  
	  <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>-->

	<title>SysVet</title>
	<link href="../css/bootstrap.min.css" rel="stylesheet">
	<link href="../css/font-awesome.min.css" rel="stylesheet">
	<link href="../css/datepicker3.css" rel="stylesheet">
	<link href="../css/styles.css" rel="stylesheet">
	
	<!--Custom Font-->
	<link href="https://fonts.googleapis.com/css?family=Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
	<!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->

</head>
<body>
	<nav class="navbar navbar-custom navbar-fixed-top" role="navigation">
		<div class="container-fluid">
			<div class="navbar-header">
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#sidebar-collapse"><span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span></button>
				<a class="navbar-brand" href="./"><span>Sys</span>Vet</a>
				<ul class="nav navbar-top-links navbar-right">
					<li class="dropdown"><a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
						<em class="fa fa-reorder"></em>
					</a>
						<ul class="dropdown-menu dropdown-messages">
							<li>
								<div class="message-body">
									<a href="./">Atendimento</a>
								</div>
							</li>
							<li class="divider"></li>
							<li>
								<div class="message-body">
									<a href="../cadastros/">Cadastro</a>
								</div>
							</li>
							<li class="divider"></li>
							<li>
								<div class="message-body">
									<a href="../estoque/">Estoque</a>
								</div>
							</li>
							<li class="divider"></li>
							<li>
								<div class="message-body">
									<a href="../financeiro/">Financeiro</a>
								</div>
							</li>
						</ul>
					</li>
					<li class="dropdown"><a class="dropdown-toggle count-info" href="../sair.php">
						<em class="fa fa-power-off"></em>
					</a>
					</li>
				</ul>
			</div>
		</div><!-- /.container-fluid -->
	</nav>