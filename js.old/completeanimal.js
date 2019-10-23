$(document).ready(function(){
    $("input[name='NomeAnimal']").blur(function(){
        var $IDAnimal = $("input[name='IDAnimal']");
        var $EspecieAnimal = $("input[name='EspecieAnimal']");
        var $RacaAnimal = $("input[name='RacaAnimal']");
        var $IDCliente = $("input[name='IDCliente']").val();
        $.getJSON('funcao_cadastroanimal.php?cliente='+$IDCliente,{ 
            NomeAnimal: $( this ).val() 
        },function( json ){
            $IDAnimal.val( json.IDAnimal );
            $EspecieAnimal.val( json.EspecieAnimal );
            $RacaAnimal.val( json.RacaAnimal );
        });
    });
});