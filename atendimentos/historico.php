
<div class="bg-light border-left" id="sidebar-wrapper">
<h4>Historico do Paciente</h4>
<hr>
    <?php


      $FichaClinicaSQL = $conexao->query(
          "SELECT * FROM fichaclinica
           WHERE IDAtendimentos = '$IDAtendimento'
          "
      );
      $ReceituarioSQL = $conexao->query(
        "SELECT * FROM receituarios
         WHERE IDAtendimentos = '$IDAtendimento'
        "
      );

      echo 'Fichas Clínicas:<br /><br />
      ';
      while($FichaClinica = mysqli_fetch_array($FichaClinicaSQL)){
        echo '
        <a href="./relatorios/fichaclinica_report.php?Documento='.$FichaClinica['ID'].'">'.date('d/m/Y', strtotime($FichaClinica['DataDocumento'])).'</a>
        <hr>
        '
        ;
      }
      echo 'Receituários:<br /><br />';
      while($Receituario = mysqli_fetch_array($ReceituarioSQL)){
        echo '
        <a data-toggle="tab" href="#Receituario">'.date('d/m/Y', strtotime($Receituario['DataDocumento'])).'</a>
        <hr>
        '
        ;
      }
    ?>

</div>