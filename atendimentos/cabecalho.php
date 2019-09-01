<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/simple-sidebar.css" rel="stylesheet">
  <link href="../css/3-col-portfolio.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.1/jquery.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>-->
  

</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
  <div class="container">
  
  <?php
    if(isset($_GET['Atendimento'])){
    echo  '<img src="../img/desconhecido.png" alt="" width="65px" height="50px" ><!-- ONDE FICA A FOTO DO ANIMAL -->';
    }else{
    echo  '
    <ul class="nav justify-content">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Atendimento
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="./agendamentos.php">Agendamentos</a>
          <a class="dropdown-item" href="./listaatendimentos.php">Atendimentos</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="./novoagendamento.php">Novo Agendamento</a>
          <a class="dropdown-item" href="./novoatendimento.php">Novo Atendimento</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="./cadastrousuario.php">Alterar Agendamento</a>
          <a class="dropdown-item" href="./cadastrousuario.php">Alterar Atendimento</a>
        </div>
      </li>
    </ul>
    ';
    }
  ?>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ml-auto mt-2 mt-lg-0">

      <?php
      include("../classes/conexao.php");
      if(isset($_GET['Atendimento'])){
        
        $IDAtendimento = $_GET['Atendimento'];
        $AtendimentoSQL = $conexao->query(
          "SELECT a.*,
           n.ID AS IDAnimal, n.Nome AS NomeAnimal, n.Sexo AS SexoAnimal,
           c.ID AS IDCliente, c.Nome AS NomeCliente, c.DataNascimento AS DataNascimentoCliente,
           c.Celular AS CelularCliente, c.Telefone AS TelefoneCliente, c.Email AS EmailCliente,
           c.CPF AS CPFCliente, c.RG AS RGCliente, c.CEP AS CEPCliente, c.Rua AS RuaCliente,
           c.Bairro AS BairroCliente, c.Numero AS NumeroCliente, c.Cidade AS CidadeCliente,
           c.Estado AS EstadoCliente,
           u.Nome AS NomeUsuario,
           t.Nome AS NomeAtendimento
          FROM atendimentos a
          INNER JOIN animais n ON n.ID = a.IDAnimal
          INNER JOIN clientes c ON c.ID = n.IDClientes
          INNER JOIN usuarios u ON u.ID = a.IDMedico
          INNER JOIN tipoatendimento t ON t.ID = a.IDTipoAtendimento
          WHERE a.ID = '$IDAtendimento'
          ");

      while($Atendimento = mysqli_fetch_array($AtendimentoSQL)){
      
        $IDAnimal = $Atendimento['IDAnimal'];

        $DataNascimentoCliente = date('d/m/Y', strtotime($Atendimento['DataNascimentoCliente']));

        if($Atendimento['SexoAnimal'] == 1){
          $SexoAnimal = 'Macho';
        }else{
          $SexoAnimal = 'Fêmea';
        }

        echo '
        
          <div class="bg p-4">
            <a href="#myModal" data-toggle="modal"><h5 class="text-dark h4"><strong>'.$Atendimento['NomeAnimal'].'</strong></h5></a>
            <span class="text-muted">
              <a href="#myModal" data-toggle="modal"><h4><small class="text-muted">
              Prontuário: '.$Atendimento['IDAnimal'].',
              '.$Atendimento['NomeAnimal'].', 
              '.$SexoAnimal.'
              </small></h4></a>
            </span>
            <span class="text-muted">
              <a href="#myModal" data-toggle="modal"><h4><small class="text-muted">
                Cliente: '.$Atendimento['NomeCliente'].' - 
                '.$Atendimento['CelularCliente'].'
                '.$Atendimento['TelefoneCliente'].'
              </small></h4></a>
            </span>
          </div>
        ';

        require('./modalatendimento.php');
      }
      }

      ?>

      </ul>
    </div>

    <ul class="nav justify-content-end">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Modulos
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href=".">Atendimento</a>
          <a class="dropdown-item" href="../cadastros/">Cadastro</a>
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