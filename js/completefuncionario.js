$(document).ready(function(){
    $("input[name='NomeFuncionario']").blur(function(){
        var $IDFuncionario = $("input[name='IDFuncionario']");
        $.getJSON('funcao_cadastrofuncionario.php',{ 
            NomeFuncionario: $( this ).val() 
        },function( json ){
            $IDFuncionario.val( json.IDFuncionario );
        });
    });
});