<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
  <?php require('../classes/conexao.php'); 
        if(empty($_COOKIE['login'])){
          echo '<script>window.location.href="../login.php"</script>';
        }else{
          $Usuario = $_COOKIE['login'];
          $AcessoSQL = $conexao->query(
            "SELECT * FROM usuarios u
             INNER JOIN funcionarios f ON f.ID = u.IDFuncionario
             INNER JOIN tipofuncionarios tf ON tf.ID = f.IDTipoFuncionarios
             WHERE (tf.agendamentos = 0
             AND tf.atendimentos = 0
             AND tf.listaatendimentos = 0
             AND tf.relatoriosatendimento = 0)
            ");
            $Acesso = mysqli_fetch_assoc($AcessoSQL);

            if(mysqli_num_rows($AcessoSQL)>=1){
              if($Acesso['Usuario'] == $Usuario){
                echo '<script>alert("Você não tem acesso a este módulo");window.location.href="../index.php"</script>';
              }
            }else{
              echo '';
            }
        }



  ?>
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">-->
  <link rel="stylesheet" href="../vendor/css/bootstrap.css">
  <link rel="stylesheet" href="../css/menu.css">
  <!--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>-->
  <script src="../vendor/js/bootstrap.js"></script>
  <script
    src="https://code.jquery.com/jquery-3.2.1.min.js"
    integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4="
    crossorigin="anonymous">
  </script>
  <script src="../js/consultacep.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>
  <script type="text/javascript">
    $("#telefone").mask("(00) 0000-0000");
    $("#celular").mask("(00) 00000-0000");
    $('#cpf').mask("000.000.000-00");
  </script>
  <!--<script type="text/javascript" src="../js/jquery-1.4.2.js"></script>
  <script type='text/javascript' src="../js/jquery.autocomplete.js"></script>
  <script type='text/javascript' src="../js/completeraca.js"></script>
  <script type='text/javascript' src="../js/autocompletes.js"></script>
  <script type='text/javascript' src="../js/completefornecedor.js"></script>
  <script type='text/javascript' src="../js/completefuncionario.js"></script>
  <link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />
  <script language="JavaScript" type="text/javascript" src="../MascaraValidacao.js"></script>>-->
  

  <title>SysVet Sistemas</title>
  <nav class="navbar navbar-default navbar-fixed-top" style="/!*border: 2px solid #83eebc;*/">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
        </div>
        <div id="navbar" class="navbar-collapse collapse">
          <ul class="nav navbar-nav">
          <?php if(!isset($_GET['Atendimento'])){ ?>
          <li class="dropdown">
              <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><strong>Atendimento</strong> <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li><a href="./agendamentos.php">Agendamentos</a></li>
                <li><a href="./listaatendimentos.php">Atendimentos</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="./novoagendamento.php">Novo Agendamento</a></li>
                <li><a href="./novoatendimento.php">Novo Atendimento</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="./cadastrousuario.php">Alterar Agendamento</a></li>
                <li><a href="./cadastrousuario.php">Alterar Atendimento</a></li>
              </ul>
          </li>
          <?php } ?>
          <?php
            if(isset($_GET['Atendimento'])){
                      echo  '<img src="../img/desconhecido.png" alt="" width="65px" height="50px" ><!-- ONDE FICA A FOTO DO ANIMAL -->';
            }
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
                      <a href="#myModal" data-toggle="modal"><h5 class="text-dark" style="color: #1e272e;"><strong>'.$Atendimento['NomeAnimal'].'</strong></h5></a>
                      <span class="text-muted">
                        <a href="#myModal" data-toggle="modal"><h4><small class="text-muted" style="color: #1e272e;">
                          Prontuário: '.$Atendimento['IDAnimal'].',
                          '.$Atendimento['NomeAnimal'].', 
                          '.$SexoAnimal.'
                        </small></h4></a>
                      </span>
                      <span class="text-muted">
                        <a href="#myModal" data-toggle="modal"><h4><small class="text-muted" style="color: #1e272e;">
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
          <ul class="nav navbar-nav navbar-right">
            <li><a href="./">Inicio</a></li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Módulos <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li><a href="./">Atendimento</a></li>
                <li><a href="../cadastros/">Cadastro</a></li>
                <li><a href="./novoatendimento.php">Estoque</a></li>
                <li><a href="./novoatendimento.php">Financeiro</a></li>
              </ul>
            </li>
            <li><a href="../sair.php">Sair <span class="sr-only">(current)</span></a></li>
          </ul>
        </div><!--/.nav-collapse -->
      </div>
    </nav>
</head>