
$().ready(function() {
    $('#inputNome').autocomplete('autocompletecliente.php', {
        width: 260,
        matchContains: true,
        selectFirst: false
    });
});


$().ready(function() {
    $('#inputRaca').autocomplete('autocompleteraca.php', {
        width: 260,
        matchContains: true,
        selectFirst: false
    });
});

$().ready(function() {
    $('#inputFornecedor').autocomplete('autocompletefornecedor.php', {
        width: 715,
        matchContains: true,
        selectFirst: false
    });
});

$().ready(function() {
    $('#inputFuncionario').autocomplete('autocompletefuncionario.php', {
        width: 715,
        matchContains: true,
        selectFirst: false
    });
});

$().ready(function() {
    $("input[name='IDCliente']").blur(function(){
        $('#inputAnimal').autocomplete('autocompleteanimal.php', {
            width: 260,
            matchContains: true,
            selectFirst: true
        });
    });
});//AutoComplete Atendimento - Animais do cliente

