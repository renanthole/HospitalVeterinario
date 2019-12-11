<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
<div class="container-fluid">
    <h1 class="mt-4">Novo Item</h1>
    <div class="col-lg-6">
        <form action="funcoes/fnc_cadastrar_itprescricao.php" method="POST" id="formItem">
            <div class="form-group">
                <label for="">Nome:</label>
                <input type="text" name="NomeItem" class="form-control" id="NomeItem">
            </div>
            <div class="form-group">
                <label for="">Medicamento:</label>
                <div class="row">
                    <div class="col-lg-2">
                        <input type="text" name="IDMedicamento" id="IDMedicamento" class="form-control">
                    </div>
                    <div class="col-lg-10">
                        <div class="input-group">
                            <input type="text" name="NomeMedicamento" id="NomeMedicamento" class="form-control" readonly>
                            <span class="input-group-btn">
                              <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalMedicamento-lg"><i class="glyphicon glyphicon-search"></i></button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <?php require('modals/modalmedicamentos.php'); ?>
            <div class="form-group">
                <label for="">Exame:</label>
                <div class="row">
                    <div class="col-lg-2">
                        <input type="text" name="IDExame" id="IDExame" class="form-control">
                    </div>
                    <div class="col-lg-10">
                        <div class="input-group">
                            <input type="text" name="NomeExame" id="NomeExame" class="form-control" readonly>
                            <span class="input-group-btn">
                              <button class="btn btn-primary" type="button" data-toggle="modal" data-target=".bs-example-modalExame-lg"><i class="glyphicon glyphicon-search"></i></button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <?php require('modals/modalexames.php'); ?>
            <div class="form-group">
                <button class="btn btn-primary">Cadastrar</button>
                <a href="exames.php" class="btn btn-default">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require('./rodape.php'); ?>
<script src="../vendor/datatables/jquery.dataTables.js"></script>
<script src="../vendor/datatables/dataTables.bootstrap4.js"></script>
<script src="../js/demo/datatables-demo.js"></script>	
<!--<script src="http://malsup.github.com/jquery.form.js"></script> -->
<script src="../js/ajaxForm.js"></script> 
<script>
      IDMedicamentos = $('#IDMedicamento');
      IDMedicamentos.blur(function(){
        $.ajax({
          url: 'selects/retorna_medicamentos.php',
          method: 'POST',
          data: { 'ID' : IDMedicamentos.val() },
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDMedicamento').val(data.ID);
            $('#NomeMedicamento').val(data.Nome);
          }
        })
      })
</script>
<script>
      IDExames = $('#IDExame');
      IDExames.blur(function(){
        $.ajax({
          url: 'selects/retorna_exames.php',
          method: 'POST',
          data: { 'ID' : IDExames.val() },
          success: function(data){
            console.log(data);
            data = $.parseJSON(data);
            $('#IDExame').val(data.ID);
            $('#NomeExame').val(data.Nome);
          }
        })
      })
</script>
<script>
    $('#formItem').ajaxForm({
        success: function(data){
            if(data==1){
                alert("Item cadastrado com sucesso");
            }else{
                alert("Ops, algo deu errado");
            }
        }
    })
</script>
