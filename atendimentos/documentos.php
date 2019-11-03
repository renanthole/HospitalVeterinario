<?php
      $IDAtendimento = $_GET['Atendimento'];
      require('../classes/conexao.php');
?>
<div class="container-fluid">
<h1>Documentos</h1>
<hr>
<?php
    $FichaClinicaSQL = $conexao->query("SELECT f.*, u.Nome AS NomeMedico FROM fichaclinica f
                                        INNER JOIN usuarios u ON u.Usuario = f.UsuarioCadastro
                                        WHERE IDAtendimentos = $IDAtendimento");
    $ReceituariosSQL = $conexao->query("SELECT r.*, u.Nome AS NomeMedico FROM receituarios r
                                        INNER JOIN usuarios u ON u.Usuario = r.UsuarioCadastro
                                        WHERE IDAtendimentos = $IDAtendimento");
    $FichaInternacaoSQL = $conexao->query("SELECT f.*, u.Nome AS NomeMedico FROM fichainternacao f
                                           INNER JOIN usuarios u ON u.Usuario = f.UsuarioCadastro                                           
                                           WHERE IDAtendimentos = $IDAtendimento");
    $FichaCirurgicaSQL = $conexao->query("SELECT f.*, u.Nome AS NomeMedico FROM fichacirurgica f
                                          INNER JOIN usuarios u ON u.Usuario = f.UsuarioCadastro                                               
                                          WHERE IDAtendimentos = $IDAtendimento");
?>
    <div class="col-lg-4">
        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
            <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                  <a role="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                    Fichas Clínicas
                  </a>
                </h4>
              </div>
              <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
                  <?php 
                    while($FichaClinica = mysqli_fetch_array($FichaClinicaSQL)){
                        echo '<a href="relatorios/fichaclinica_report.php?Documento='.$FichaClinica['ID'].'">'.$FichaClinica['NomeMedico'].' - '.date('d/m/Y', strtotime($FichaClinica['DataDocumento'])).'</a><br />';
                    }
                  ?>
                </div>
              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="headingTwo">
                <h4 class="panel-title">
                  <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    Receituarios
                  </a>
                </h4>
              </div>
              <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                <div class="panel-body">
                  <?php
                    while($Receituarios = mysqli_fetch_array($ReceituariosSQL)){
                        echo '<a href="relatorios/receituario_report.php?Documento='.$Receituarios['ID'].'">'.$Receituarios['NomeMedico'].' - '.date('d/m/Y', strtotime($Receituarios['DataDocumento'])).'</a>';
                    }
                  ?>
                </div>
              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="headingThree">
                <h4 class="panel-title">
                  <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    Fichas de Internação
                  </a>
                </h4>
              </div>
              <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                <div class="panel-body">
                    <?php
                    while($FichaInternacao = mysqli_fetch_array($FichaInternacaoSQL)){
                        echo '<a href="relatorios/fichainternacao_report.php?Documento='.$FichaInternacao['ID'].'">'.$FichaInternacao['NomeMedico'].' - '.date('d/m/Y', strtotime($FichaInternacao['DataDocumento'])).'</a> <br />';
                    }
                  ?>
                </div>
              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="headingFour">
                <h4 class="panel-title">
                  <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                    Receituarios
                  </a>
                </h4>
              </div>
              <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">
                <div class="panel-body">
                  <?php
                    while($FichaCirurgica = mysqli_fetch_array($FichaCirurgicaSQL)){
                        echo '<a href="relatorios/fichacirurgica_report.php?Documento='.$FichaCirurgica['ID'].'">'.$FichaCirurgica['NomeMedico'].' - '.date('d/m/Y', strtotime($FichaCirurgica['DataDocumento'])).'</a>';
                    }
                  ?>
                </div>
              </div>
            </div>
        </div>
    </div>
    <iframe src="http://docs.google.com/gview?url=http://192.168.1.3/hospitalveterinario/atendimentos/relatorios/receituario_report.php?Documento=34" style="width:600px; height:500px;" frameborder="0"></iframe>
</div>