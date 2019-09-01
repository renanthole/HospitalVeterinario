<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<?php require('../classes/conexao.php'); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../css/simple-sidebar.css" rel="stylesheet">
<link href="../css/3-col-portfolio.css" rel="stylesheet">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
<div class="container">
  <div class="collapse navbar-collapse" id="navbarSupportedContent">
  <ul class="nav justify-content">
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Cadastros
      </a>
      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
        <a class="dropdown-item" href="./cadastrocliente.php">Cadastrar Cliente</a>
        <a class="dropdown-item" href="./cadastroanimal.php">Cadastrar Animais</a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="./cadastrofuncionario.php">Cadastrar Funcionários</a>
        <a class="dropdown-item" href="./cadastrousuario.php">Cadastrar Usuários</a>
      </div>
    </li>
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Tabelas
      </a>
      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
        <a class="dropdown-item" href="./doencas.php">Doenças</a>
        <a class="dropdown-item" href="./especies.php">Espécies</a>
        <!--<div class="dropdown-divider"></div>-->
        <a class="dropdown-item" href="./exames.php">Exames</a>
        <a class="dropdown-item" href="./fornecedores.php">Fornecedores</a>
        <a class="dropdown-item" href="./laboratorios.php">Laboratorios</a>
        <a class="dropdown-item" href="./medicamentos.php">Medicamentos</a>
        <a class="dropdown-item" href="./cadastroperfilfuncionario.php">Perfil de Usuários</a>
        <a class="dropdown-item" href="./produtos.php">Produtos</a>
        <a class="dropdown-item" href="./racas.php">Raças</a>
        <a class="dropdown-item" href="./produtos.php">Produtos</a>
        <a class="dropdown-item" href="./vacinas.php">Vacinas</a>
      </div>
    </li>
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Relatórios
      </a>
      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
        <a class="dropdown-item" href="./cadastrocliente.php">Animais por Clientes</a>
        <a class="dropdown-item" href="./cadastroanimal.php">Clientes</a>
        <div class="dropdown-divider"></div>
      </div>
    </li>
  </ul>
  </div>
  <ul class="nav justify-content-end">
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Módulos
      </a>
      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
        <a class="dropdown-item" href="../atendimentos/">Atendimento</a>
        <a class="dropdown-item" href=".">Cadastro</a>
        <!--<div class="dropdown-divider"></div>-->
        <a class="dropdown-item" href="./novoatendimento.php">Estoque</a>
        <a class="dropdown-item" href="./novoatendimento.php">Financeiro</a>
      </div>
    </li>
    <li class="nav-item active">
      <a class="nav-link" href="../">Inicio <span class="sr-only">(current)</span></a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="../sair.php">Sair</a>
    </li>
  </ul>
  </div>
</nav>

      
    
</body>
</html>