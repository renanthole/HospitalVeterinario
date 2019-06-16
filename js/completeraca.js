
$(document).ready(function(){
    $("input[name='Raca']").blur(function(){
        var $IDRaca = $("input[name='IDRaca']");
        $.getJSON('funcao_raca.php',{ 
            Raca: $( this ).val() 
        },function( json ){
            $IDRaca.val( json.IDRaca );
        });
    });
});