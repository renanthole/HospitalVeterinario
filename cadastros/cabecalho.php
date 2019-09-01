<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
  <?php require('../classes/conexao.php'); ?>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
</head>
<body>

<nav class="navbar navbar-default">
  <div class="container-fluid">
    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      <div class="navbar-header" id="navbarSupportedContent">
        <ul class="nav navbar-nav">
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
              Cadastros
            </a>
            <ul class="dropdown-menu">
              <li><a href="./cadastrocliente.php">Cadastrar Cliente</a></li>
              <li><a href="./cadastroanimal.php">Cadastrar Animais</a></li>
              <li role="separator" class="divider"></li>
              <li><a href="./cadastrofuncionario.php">Cadastrar Funcionários</a></li>
              <li><a href="./cadastrousuario.php">Cadastrar Usuários</a></li>
            </ul>
          </li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
              Tabelas
            </a>
            <ul class="dropdown-menu">
              <li><a href="./doencas.php">Doenças</a></li>
              <li><a href="./especies.php">Espécies</a></li>
              <li><a href="./exames.php">Exames</a></li>
              <li><a href="./fornecedores.php">Fornecedores</a></li>
              <li><a href="./laboratorios.php">Laboratorios</a></li>
              <li><a href="./medicamentos.php">Medicamentos</a></li>
              <li><a href="./cadastroperfilfuncionario.php">Perfil de Usuários</a></li>
              <li><a href="./produtos.php">Produtos</a></li>
              <li><a href="./racas.php">Raças</a></li>
              <li><a href="./produtos.php">Produtos</a></li>
              <li><a href="./vacinas.php">Vacinas</a></li>
            </ul>
          </li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
              Relatórios
            </a>
            <ul class="dropdown-menu">
              <li><a href="./cadastrocliente.php">Animais por Clientes</a></li>
              <li><a href="./cadastroanimal.php">Clientes</a></li>
            </ul>
          </li>
        </ul>
      </div>
      <ul class="nav navbar-nav navbar-right">
        <li><a href="./">Inicio</a></li>
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
            Módulos
          </a>
          <ul class="dropdown-menu">
            <li><a href="../atendimentos/">Atendimento</a></li>
            <li><a href=".">Cadastro</a></li>
            <li><a href="./novoatendimento.php">Estoque</a></li>
            <li><a href="./novoatendimento.php">Financeiro</a></li>
          </ul>
        </li>
        <li><a href="../sair.php">Sair</a></li>
      </ul>
    </div>
  </div>
</nav>

      
    
</body>
</html>