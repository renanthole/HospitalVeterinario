<div class="container-fluid">
<h1>Documentos</h1>
<hr>
<h5>Fichas Clínicas</h5>
<?php
    $FichaClinicaSQL = $conexao->query("SELECT * FROM fichaclinica WHERE IDAtendimentos = $IDAtendimento");

    while($FichaClinica = mysqli_fetch_array($FichaClinicaSQL)){
        echo '<a target="_blank" href="./relatorios/fichaclinica_report.php?Documento='.$FichaClinica['ID'].'">Atendimento: '.$FichaClinica['IDAtendimentos'].'</a>';
    }
?>
</div>