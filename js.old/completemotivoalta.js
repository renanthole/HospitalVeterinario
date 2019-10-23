$(document).ready(function(){
    $("input[name='NomeMotivoAltas']").blur(function(){
        var $IDMotivoAltas = $("input[name='IDMotivoAltas']");
        $.getJSON('funcao_completemotivoalta.php',{ 
            NomeMotivoAltas: $( this ).val() 
        },function( json ){
            $IDMotivoAltas.val( json.IDMotivoAltas );
        });
    });
});