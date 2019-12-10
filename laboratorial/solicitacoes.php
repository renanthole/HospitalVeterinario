<?php require('cabecalho.php'); ?>
<?php require('menulateral.php'); ?>
<?php require('selects/listaSolicitacoes.php'); ?>
<link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
<h1>Solicitações de Exame</h1>
<script>
// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTableAnimais').DataTable();
});
</script>
<div class="container-fluid">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTableAnimais" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Paciente</th>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Médico</th>
                    <th></th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>#</th>
                    <th>Paciente</th>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Médico</th>
                    <th></th>
                </tr>
            </tfoot>
            <tbody>
            <?php while($Exames = mysqli_fetch_array($ExamesSQL)){ ?>
            <?php
                $Data = date('d/m/Y', strtotime($Exames['DataSolicitacao']));
                $Hora = date('H:i', strtotime($Exames['DataSolicitacao']));
            ?>
              <tr>
                  <th><?php echo $Exames['ID']; ?></th>
                  <td><?php echo $Exames['Animal']; ?></td>
                  <td><?php echo $Data; ?></td>
                  <td><?php echo $Hora; ?></td>
                  <td><?php echo $Exames['Medico']; ?></td>
                  <td><a href="atender_Solicitacao.php?Solicitacao=<?php echo $Exames['ID']; ?>" class="btn btn-primary">Atender</a></td>
              </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php require('rodape.php'); ?>
<script src="../vendor/datatables/jquery.dataTables.js"></script>
<script src="../vendor/datatables/dataTables.bootstrap4.js"></script>
<script src="../js/demo/datatables-demo.js"></script>