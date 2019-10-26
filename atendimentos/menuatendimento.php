<?php $IDAtendimento = $_GET['Atendimento']; ?>
<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
		<div class="divider"></div>
		<ul class="nav menu">
		<li><a href="listaatendimentos.php">Lista de Atendimentos</a></li>
		<li class="parent "><a data-toggle="collapse" href="#sub-item-1">
				<em class="fa fa-group">&nbsp;</em> Fichas <span data-toggle="collapse" href="#sub-item-1" class="icon pull-right"><em class="fa fa-plus"></em></span>
				</a>
				<ul class="children collapse" id="sub-item-1">
					<li><a onclick="carregar('./fichaclinica.php?Atendimento=<?php echo $IDAtendimento;?>')" href="#">Ficha Clínica</a></li>
              		<li><a onclick="carregar('./receituario.php?Atendimento=<?php echo $IDAtendimento;?>')" href='#'>Receituário</a></li>
              		<li><a onclick="carregar('./fichainternacao.php?Atendimento=<?php echo $IDAtendimento;?>')" href="#">Ficha de Internação</a></li>
              		<li><a onclick="carregar('./altamedica.php?Atendimento=<?php echo $IDAtendimento;?>')" href="#">Alta Médica</a></li>
				</ul>
			</li>
			<li class="parent "><a data-toggle="collapse" href="#sub-item-2">
				<em class="fa fa-user-md">&nbsp;</em> Prescrições <span data-toggle="collapse" href="#sub-item-2" class="icon pull-right"><em class="fa fa-plus"></em></span>
				</a>
				<ul class="children collapse" id="sub-item-2">
					<li><a onclick="carregar('./prescricao.php?Atendimento=<?php echo $IDAtendimento;?>')" href="#">Prescrição</a></li>
				</ul>
			</li>
			<li class="parent "><a data-toggle="collapse" href="#sub-item-3">
				<em class="fa fa-navicon">&nbsp;</em> Documentos <span data-toggle="collapse" href="#sub-item-3" class="icon pull-right"><em class="fa fa-plus"></em></span>
				</a>
				<ul class="children collapse" id="sub-item-3">
					<li><a onclick="carregar('./documentos.php?Atendimento=<?php echo $IDAtendimento;?>')" href="#">Prontuário</a></li>
				</ul>
			</li>
		</ul>
  </div>
  <div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
