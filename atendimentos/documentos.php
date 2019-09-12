<div class="container-fluid">
<h1>Documentos</h1>
<hr>
<?php
    $FichaClinicaSQL = $conexao->query("SELECT * FROM fichaclinica WHERE IDAtendimentos = $IDAtendimento");
    $ReceituariosSQL = $conexao->query("SELECT * FROM receituarios WHERE IDAtendimentos = $IDAtendimento");
    $FichaInternacaoSQL = $conexao->query("SELECT * FROM fichainternacao WHERE IDAtendimentos = $IDAtendimento");
    $FichaCirurgicaSQL = $conexao->query("SELECT * FROM fichacirurgica WHERE IDAtendimentos = $IDAtendimento");
    //$PrescricaoSQL = $conexao->query("SELECT * FROM prescricao WHERE IDAtendimentos = $IDAtendimento");


    echo '
    <button class="btn btn-primary" type="button">
        Fichas Clínicas <span class="badge">'.mysqli_num_rows($FichaClinicaSQL).'</span>
    </button>    
    <button class="btn btn-primary" type="button">
        Receituários <span class="badge">'.mysqli_num_rows($ReceituariosSQL).'</span>
    </button>
    <button class="btn btn-primary" type="button">
        Fichas Internação <span class="badge">'.mysqli_num_rows($FichaInternacaoSQL).'</span>
    </button>
    <button class="btn btn-primary" type="button">
        Fichas Cirurgica <span class="badge">'.mysqli_num_rows($FichaCirurgicaSQL).'</span>
    </button>
    ';
    while($FichaClinica = mysqli_fetch_array($FichaClinicaSQL)){
        echo '
        <!--<a target="_blank" href="./relatorios/fichaclinica_report.php?Documento='.$FichaClinica['ID'].'">Atendimento: '.$FichaClinica['IDAtendimentos'].'</a>-->
        ';
    }
?>
</div>