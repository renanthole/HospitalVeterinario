$(document).ready(function(){
    $("input[name='NomeMedico']").blur(function(){
        var $IDMedico = $("input[name='IDMedico']");
        var $CRMVMedico = $("input[name='CRMVMedico']");
        $.getJSON('funcao_cadastromedico.php',{ 
            NomeMedico: $( this ).val() 
        },function( json ){
            $IDMedico.val( json.IDMedico );
            $CRMVMedico.val( json.CRMVMedico );
        });
    });
});