<?php $IDAtendimento = $_GET['Atendimento'];
require('./cabecalhoatd.php'); ?>
<?php require('./menuatendimento.php'); ?>
<div class="container-fluid" id="teste">
</div>

<script>
    function carregar(pagina){
        //$("#teste").append(pagina);
        $.ajax({              
             type: 'post',
             data: 'function=carregar',
             url: pagina,
             success: function(retorno){ 
               $('#teste').html(retorno); 	
               //location.reload(); 			
             }
        });   
    }
</script>
<?php require('./rodape.php'); ?>
