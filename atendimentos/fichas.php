<ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href="#FichaClinica">Ficha Clínica</a></li>
    <li><a data-toggle="tab" href="#Receituario">Receituário</a></li>
    <li><a data-toggle="tab" href="#FichaInternacao">Ficha de Internação</a></li>
    <li><a data-toggle="tab" href="#FichaCirurgia">Ficha Cirúrgica</a></li>
    <li><a data-toggle="tab" href="#AltaMedica">Alta Médica</a></li>
</ul>
<div class="container-fluid">
  <div class="tab-content">
      <div id="FichaClinica" class="tab-pane fade in active">
          <?php require("fichaclinica.php");?>
      </div>
      <div id="Receituario" class="tab-pane fade">
          <?php require("receituario.php");?>
      </div>
      <div id="FichaInternacao" class="tab-pane fade">
        <?php require("fichainternacao.php");?>
      </div>
      <div id="FichaCirurgia" class="tab-pane fade">
        <?php require("fichacirurgia.php");?>
      </div>
      <div id="AltaMedica" class="tab-pane fade">
        <?php require("altamedica.php");?>
      </div>
  </div>
</div>
