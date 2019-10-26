$(document).ready(function(){
    $("input[name='NomeLeito']").blur(function(){
        var $IDLeito = $("input[name='IDLeito']");
        $.getJSON('funcao_leito.php',{ 
            NomeLeito: $( this ).val() 
        },function( json ){
            $IDLeito.val( json.IDLeito );
        });
    });
});