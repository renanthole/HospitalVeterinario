$(document).ready(function(){
    $("input[name='NomeFornecedor']").blur(function(){
        var $IDFornecedor = $("input[name='IDFornecedor']");
        $.getJSON('funcao_cadastrofornecedor.php',{ 
            NomeFornecedor: $( this ).val() 
        },function( json ){
            $IDFornecedor.val( json.IDFornecedor );
        });
    });
});