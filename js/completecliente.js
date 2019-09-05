$(document).ready(function(){
    $("input[name='NomeCliente']").blur(function(){
        var $IDCliente = $("input[name='IDCliente']");
        var $CPFCliente = $("input[name='CPFCliente']");
        $.getJSON('funcao_cadastrocliente.php',{ 
            NomeCliente: $( this ).val() 
        },function( json ){
            $IDCliente.val( json.IDCliente );
            $CPFCliente.val( json.CPFCliente );
            location.reload();
        });
    });
});