<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<div class="container-fluid">
    <h1 class="mt-4">Novo Exame</h1>
    <div class="col-lg-6">
        <form action="funcoes/fnc_cadastrar_exame.php" method="POST" id="formExame">
            <div class="form-group">
                <label for="">Nome:</label>
                <input type="text" name="Exame" class="form-control" id="NomeExame">
            </div>
            <div class="form-group">
                <label for="">Tipo de Exame:</label>
                <select name="TipoExame" class="TipoExame">
                    <option value="0">Laboratorial</option>
                    <option value="1">Imagem</option>
                </select>
            </div>
            <div class="form-group">
                <button class="btn btn-primary">Cadastrar</button>
                <a href="exames.php" class="btn btn-default">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require('./rodape.php'); ?>	
<!--<script src="http://malsup.github.com/jquery.form.js"></script> -->
<script src="../js/ajaxForm.js"></script> 
<script>
    $('#formExame').ajaxForm({
        success: function(data){
            if(data==1){
                alert("Exame cadastrado com sucesso");
            }else{
                alert("Ops, algo deu errado");
            }
        }
    })
</script>
