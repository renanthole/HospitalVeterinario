<?php $Solicitacao = $_GET['Solicitacao']; ?>
<?php require('cabecalho.php'); ?>
<?php require('menulateral.php'); ?>
<div class="container-fluid">
<h3>Atender Pedido</h3>
    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
        <form action="funcoes/fnc_insere_laudo.php" method="POST" id="formLaudos" enctype="multipart/form-data">
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label for="">ID:</label>
                        <input type="text" name="IDSolicitacao" class="form-control" value="<?php echo $Solicitacao; ?>" readonly>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label for="">Anexar Laudo:</label>
                        <input type="file" name="ArquivoLaudo" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <button class="btn btn-primary">Salvar</button>
                <a href="solicitacoes.php" class="btn btn-default">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require('rodape.php'); ?>
<script>
    $('#formLaudos').ajaxForm({
        success: function(data){
            if(data==1){
                alert("Laudo inserido com sucesso");
            }else{
                alert("Ops, algo deu errado");
            }
        }
    })
</script>