<?php
require('./cabecalho.php');
require('./menulateral.php');
?>
<link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
<div class="container-fluid">
    <h4>Atendimentos</h4>
    <form action="relatorios/atendimentos_report.php" method="POST">
        <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
            <div class="form-group">
                <label for="">Periodo:</label>
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label for="">De:</label>
                        <input type="date" name="DataInicio" class="form-control">
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label for="">Até:</label>
                        <input type="date" name="DataFim" class="form-control">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="">Tipo de Atendimento:</label>
                <div class="row">
                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <select name="TipoAtendimento" class="form-control">
                        <option value="" selected></option>
                    <?php
                      $AtendimentosSQL = $conexao->query("SELECT * FROM tipoatendimento ORDER BY Nome");
                      while($Atendimento = mysqli_fetch_array($AtendimentosSQL)){
                        echo '<option value="'.$Atendimento['ID'].'">'.$Atendimento['Nome'].'</option>';
                      }
                    ?>
                    </select>
                    </div>
                </div>
            </div>
            <?php require('modals/modalanimais.php'); ?>
            <div class="form-group">
                <h4>Animal:</h4>
                <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label for="">Código</label>
                        <input type="text" class="form-control" id="IDAnimal" name="IDAnimal" readonly>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label for="">Nome:</label>
                        <div class="input-group">
                        <input type="text" class="form-control" id="NomeAnimal" name="NomeAnimal" placeholder="">
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button" data-toggle="modal" data-target=".bs-example-modalAnimal-lg"><i class="glyphicon glyphicon-search"></i></button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <button class="btn btn-primary" formtarget="_blank">Gerar <i class="glyphicon glyphicon-list-alt"></i></button>
            <a href="./" class="btn btn-default">Cancelar</a>
        </div>
    </form>
</div>

<?php
require('./rodape.php');
?>
<script src="../vendor/datatables/jquery.dataTables.js"></script>
<script src="../vendor/datatables/dataTables.bootstrap4.js"></script>
<script src="../js/demo/datatables-demo.js"></script>