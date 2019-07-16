<div class="bg-light border-left" id="sidebar-wrapper">
<h4>Historico do Paciente</h4>
<hr>
    <?php

      while($Historico = mysqli_fetch_array($HistoricoSQL)){
        echo '
        <a href="./relatorios/fichaclinica_report.php?Documento='.$Historico['ID'].'">Ficha Clinica - '.date('d/m/Y', strtotime($Historico['DataDocumento'])).'</a>
        <hr>
        '
        ;
      }

    ?>

</div>