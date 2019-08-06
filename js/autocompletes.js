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
    var cliente = $("#inputIDCliente").val();
        $('#inputAnimal').autocomplete('autocompleteanimal.php?cliente='+cliente, {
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

$().ready(function() {
    $('#inputPrescricao').autocomplete('autocompleteprescricao.php', {
        width: 715,
        matchContains: true,
        selectFirst: false
    });
});

$().ready(function() {
    $('#inputMotivoAlta').autocomplete('autocompletealtamedica.php', {
        width: 715,
        matchContains: true,
        selectFirst: false
    });
});

$().ready(function() {
    $('#inputLeito').autocomplete('autocompleteleito.php', {
        width: 715,
        matchContains: true,
        selectFirst: false
    });
});

