<?php
      $IDAtendimento = $_GET['Atendimento'];
      require('../classes/conexao.php');
?>
<div class="container-fluid">
<h1>Exames</h1>
<hr>
<?php
    $LaudosSQL = $conexao->query(
                                "SELECT l.arquivo, l.DataCadastro, p.ID AS Prescricao, ip.Nome AS Exame FROM laudos l
                                INNER JOIN prescricoes p ON p.ID = l.IDPrescricoes
                                INNER JOIN itprescrito it ON it.IDPrescricoes = p.ID
                                INNER JOIN itensprescricao ip ON ip.ID = it.IDItemPrescrito
                                WHERE ip.IDExames IS NOT NULL
                                AND p.IDAtendimentos = $IDAtendimento");
?>
<?php while($Laudos = mysqli_fetch_array($LaudosSQL)) {?>
    <div class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
          <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="heading">
                <h4 class="panel-title">
                  <a class="collapsed" role="button" data-toggle="collapse" data-parent="#collapse<?php echo $Laudos['Prescricao']; ?>" href="#collapse<?php echo $Laudos['Prescricao']; ?>" aria-expanded="false" aria-controls="collapse">
                    Prescrição nº <?php echo $Laudos['Prescricao']; ?> - Exame: <?php echo $Laudos['Exame']; ?>
                  </a>
                </h4>
              </div>
              <div id="collapse<?php echo $Laudos['Prescricao']; ?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading">
                <div class="panel-body">
                    <a href="../laudos/<?php echo $Laudos['arquivo']; ?>" target="_blank">
                        <embed src="../laudos/<?php echo $Laudos['arquivo']; ?>" width="1000" height="1000" type='application/pdf'><br />
                    </a>
                </div>
              </div>
            </div>
        </div>
    </div>
    <?php } ?>
</div>