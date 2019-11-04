<?php
      $IDAtendimento = $_GET['Atendimento'];
      require('../classes/conexao.php');
?>
<div class="container-fluid">
<h1>Documentos</h1>
<hr>
<?php
    $EutanasiaSQL = $conexao->query("SELECT f.*, u.Nome AS NomeMedico FROM eutanasia f
                                        INNER JOIN usuarios u ON u.Usuario = f.UsuarioCadastro
                                        WHERE IDAtendimentos = $IDAtendimento");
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
              <div class="panel-heading" role="tab" id="heading1">
                <h4 class="panel-title">
                  <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse1" aria-expanded="false" aria-controls="collapse1">
                    Ficha Cirúrgica
                  </a>
                </h4>
              </div>
              <div id="collapse1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading1">
                <div class="panel-body">
                  <?php
                  if(mysqli_num_rows($FichaCirurgicaSQL)){
                    while($FichaCirurgica = mysqli_fetch_array($FichaCirurgicaSQL)){
                        echo '<a href="relatorios/receituario_report.php?Documento='.$FichaCirurgica['ID'].'" target="_blank">'.$FichaCirurgica['NomeMedico'].' - '.date('d/m/Y', strtotime($Receituarios['DataDocumento'])).'</a> <br />';
                    }
                  }else{
                    echo 'Nenhum registro';
                  }
                  ?>
                </div>
              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="heading2">
                <h4 class="panel-title">
                  <a role="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse2" aria-expanded="false" aria-controls="collapse2">
                    Fichas Clínicas
                  </a>
                </h4>
              </div>
              <div id="collapse2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading2">
                <div class="panel-body">
                  <?php 
                  if(mysqli_num_rows($FichaClinicaSQL)){
                    while($FichaClinica = mysqli_fetch_array($FichaClinicaSQL)){
                        echo '<a href="relatorios/fichaclinica_report.php?Documento='.$FichaClinica['ID'].'" target="_blank">'.$FichaClinica['NomeMedico'].' - '.date('d/m/Y', strtotime($FichaClinica['DataDocumento'])).'</a><br />';
                    }
                  }else{
                    echo 'Nenhum registro';
                  }
                  ?>
                </div>
              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="heading3">
                <h4 class="panel-title">
                  <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse3" aria-expanded="false" aria-controls="collapse3">
                    Fichas de Internação
                  </a>
                </h4>
              </div>
              <div id="collapse3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading3">
                <div class="panel-body">
                    <?php
                  if(mysqli_num_rows($FichaInternacaoSQL)){
                    while($FichaInternacao = mysqli_fetch_array($FichaInternacaoSQL)){
                        echo '<a href="relatorios/fichainternacao_report.php?Documento='.$FichaInternacao['ID'].'" target="_blank">'.$FichaInternacao['NomeMedico'].' - '.date('d/m/Y', strtotime($FichaInternacao['DataDocumento'])).'</a> <br />';
                    }
                  }else{
                    echo 'Nenhum registro';
                  }
                  ?>
                </div>
              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="heading4">
                <h4 class="panel-title">
                  <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse4" aria-expanded="false" aria-controls="collapse4">
                    Eutanásia
                  </a>
                </h4>
              </div>
              <div id="collapse4" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading4">
                <div class="panel-body">
                  <?php
                  if(mysqli_num_rows($EutanasiaSQL)){
                    while($Eutanasia = mysqli_fetch_array($EutanasiaSQL)){
                        echo '<a href="relatorios/termoeutanasia_report.php?Documento='.$Eutanasia['IDAtendimentos'].'" target="_blank">'.$Eutanasia['NomeMedico'].' - '.date('d/m/Y', strtotime($Eutanasia['DataDocumento'])).'</a> <br />';
                    }
                  }else{
                    echo 'Nenhum registro';
                  }
                  ?>
                </div>
              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="heading5">
                <h4 class="panel-title">
                  <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse5" aria-expanded="false" aria-controls="collapse5">
                    Receituarios
                  </a>
                </h4>
              </div>
              <div id="collapse5" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading5">
                <div class="panel-body">
                  <?php
                  if(mysqli_num_rows($ReceituariosSQL)){
                    while($Receituarios = mysqli_fetch_array($ReceituariosSQL)){
                        echo '<a href="relatorios/receituario_report.php?Documento='.$Receituarios['ID'].'" target="_blank">'.$Receituarios['NomeMedico'].' - '.date('d/m/Y', strtotime($Receituarios['DataDocumento'])).'</a> <br />';
                    }
                  }else{
                    echo 'Nenhum registro';
                  }
                  ?>
                </div>
              </div>
            </div>
        </div>
    </div>
    <iframe src="http://docs.google.com/gview?url=http://192.168.1.3/hospitalveterinario/atendimentos/relatorios/receituario_report.php?Documento=34" style="width:600px; height:500px;" frameborder="0"></iframe>
</div>