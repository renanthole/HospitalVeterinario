<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Cadastros</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" media="screen" href="main.css" />
    <script src="main.js"></script>
</head>
<body>

<div class="d-flex" id="wrapper">

<?php
    require('./menulateral.php');
?>

<div id="page-content-wrapper">

    <?php
        require('./cabecalho.php');
    ?>

  <div class="container-fluid">
    <h1 class="mt-4">Cadastros</h1>
    <hr>
    <a href="./cadastrocliente.php">Cadastro Clientes</a> <br />
    <a href="./cadastroanimal.php">Cadastro Animal</a><br />
    <a href="./cadastrofuncionario.php">Cadastro Funcionários/Médicos</a><br />
    <a href="./cadastrousuario.php">Cadastro Usuários</a>
    <hr>
    <h5>Tabelas</h5>
    <a href="./especies.php">Espécies</a><br />
    <a href="./racas.php">Raças</a><br />
    <a href="./fornecedores.php">Fornecedores</a><br />
    <a href="./laboratorios.php">Laboratórios</a><br />
    <a href="./medicamentos.php">Medicamentos</a><br />
    <a href="./produtos.php">Produtos</a><br />
    <a href="./vacinas.php">Vacinas</a><br />
    <a href="./servicos.php">Serviços</a><br />
    <a href="./doencas.php">Doenças</a><br />
    <a href="./perfilfuncionario.php">Perfil de Usuários</a>
    <hr>
  </div>
</div>
<!-- /#page-content-wrapper -->

</div>
<!-- /#wrapper -->

<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
$("#menu-toggle").click(function(e) {
  e.preventDefault();
  $("#wrapper").toggleClass("toggled");
});
</script>
    
</body>
</html>