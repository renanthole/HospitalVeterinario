<?php
require('../classes/conexao.php');

    $tipoanimais = $_POST['TipoAnimais'];
    $unidades = $_POST['Unidade'];
    $nome = $_POST['Nome'];
    $codigobarras = $_POST['CodigoBarras'];
    $descricao = $_POST['Descricao'];
    $fornecador = $_POST['IDFornecedor'];
    $custo = $_POST['Custo'];
    $venda = $_POST['PrecoVenda'];
    $peso = $_POST['Peso'];


    $email = $_COOKIE['login'];

    $Usuario = mysqli_fetch_array($conexao->query("SELECT * FROM usuarios WHERE Email = '$email'"));
    $IDUsuario = $Usuario['ID'];

    $conexao->query("INSERT INTO 
    produtos 
    (`IDUsuario`, `IDFornecedor`, `IDTipoanimais`, `IDUnidades`, `Nome`, `CodigoBarras`, `Descricao`, `Custo`, `PrecoVenda`, `Peso`, `Ativo`, `DataInclusao`)
     VALUES ('$IDUsuario', '$fornecador', '$tipoanimais', '$unidades', '$nome', '$codigobarras', '$descricao', '$custo', '$venda', '$peso', 1, NOW())");

    header("Location:./produtos.php");

?>