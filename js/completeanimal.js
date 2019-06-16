$(document).ready(function(){
    $("input[name='NomeAnimal']").blur(function(){
        var $IDAnimal = $("input[name='IDAnimal']");
        var $EspecieAnimal = $("input[name='EspecieAnimal']");
        var $RacaAnimal = $("input[name='RacaAnimal']");
        var $IDCliente = $("input[name='IDCliente']");
        $.getJSON('funcao_cadastroanimal.php',{ 
            NomeAnimal: $( this ).val() 
        },function( json ){
            $IDAnimal.val( json.IDAnimal );
            $EspecieAnimal.val( json.EspecieAnimal );
            $RacaAnimal.val( json.RacaAnimal );
        });
    });
});