<?php
    $IDAtendimento = $_GET['Atendimento'];

    $TipoAtendimento = mysqli_fetch_assoc($conexao->query(
      "SELECT a.IDTipoAtendimento AS IDTipoAtendimento, t.Nome AS NomeTipoAtendimento FROM
       atendimentos a
       INNER JOIN tipoatendimento t ON t.ID = a.IDTipoAtendimento
       WHERE a.ID = '$IDAtendimento'"
    ));

    $IDTipoAtendimento = $TipoAtendimento['NomeTipoAtendimento'];
?>

<ul class="nav nav-pills nav-justified">
    <li class="active"><a data-toggle="tab" href="#FichaClinica">Ficha Clínica</a></li>
    <li><a data-toggle="tab" href="#Receituario">Receituário</a></li>
    <li><a data-toggle="tab" href="#FichaInternacao">Ficha de Internação</a></li>
    <?php
      if($IDTipoAtendimento == "INTERNACAO"){
    ?>
    <li><a data-toggle="tab" href="#FichaCirurgia">Ficha Cirúrgica</a></li>
    <?php
      }
    ?>
    <li><a data-toggle="tab" href="#AltaMedica">Alta Médica</a></li>
</ul>
<div class="container-fluid">
  <div class="tab-content">
      <div id="FichaClinica" class="tab-pane in active">
          <?php require("fichaclinica.php");?>
      </div>
      <div id="Receituario" class="tab-pane">
          <?php require("receituario.php"); ?>
      </div>
      <div id="FichaInternacao" class="tab-pane">
        <?php require("fichainternacao.php");?>
      </div>
      <div id="FichaCirurgia" class="tab-pane">
        <?php require("fichacirurgia.php");?>
      </div>
      <div id="AltaMedica" class="tab-pane">
        <?php require("altamedica.php");?>
      </div>
  </div>
</div>
