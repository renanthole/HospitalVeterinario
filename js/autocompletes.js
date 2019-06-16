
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
        $('#inputAnimal').autocomplete('autocompleteanimal.php', {
            width: 260,
            matchContains: true,
            selectFirst: true
        });
    });//AutoComplete Atendimento - Animais do cliente


$().ready(function() {
    $('#inputMedico').autocomplete('autocompletemedico.php', {
        width: 715,
        matchContains: true,
        selectFirst: false
    });
});
